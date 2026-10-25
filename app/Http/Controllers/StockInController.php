<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockHistories;
use App\Models\StockIn;
use App\Models\StockInDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StockInController extends Controller
{
    public function show($id)
    {
        $stockIn = StockIn::select('id','user_id','transaction_code','transaction_date','note')
                ->with([
                    'user:id,name',
                    'detail:id,stock_in_id,material_id,quantity',
                    'detail.material:id,unit_id,material_name',
                    'detail.material.unit:id,symbol'
                ])->findOrFail($id);

        return view('stock.in.show', compact('stockIn'));
    }

    public function create()
    {
        $user = auth()->user();
        $materials = Material::select('id', 'unit_id', 'material_name')
            ->with('unit:id,symbol')    
            ->get();

        return view('stock.in.create', compact('user', 'materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'transaction_date' => 'required|date',
            'note'             => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $materials = collect($request->adjustment ?? [])
                ->filter(fn($qty) => $qty > 0);

            if ($materials->isEmpty()) {
                throw new \Exception('Minimal satu material harus diinput.');
            }

            $lastIn = StockIn::latest('id')->first();
            if ($lastIn) {
                $lastNumber = (int) substr($lastIn->transaction_code, 3);
                $newNumber = $lastNumber + 1;
            } else {
                $newNumber = 1;
            }

            $transactionCode = 'TR' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

            $stockIn = StockIn::create([
                'user_id'          => $request->user_id,
                'transaction_code' => $transactionCode,
                'transaction_date' => $request->transaction_date,
                'note'             => $request->note,
            ]);

            foreach ($materials as $materialId => $qtyIn) {
                $material = Material::findOrFail($materialId);
                $beginningStock = $material->current_stock;
                $endingStock    = $beginningStock + $qtyIn;

                StockInDetail::create([
                    'stock_in_id' => $stockIn->id,
                    'material_id' => $materialId,
                    'quantity'    => $qtyIn,
                ]);

                $material->update([
                    'current_stock' => $endingStock
                ]);

                $stockIn->histories()->create([
                    'user_id'          => $request->user_id,
                    'material_id'      => $materialId,
                    'history_date'      => $request->transaction_date,
                    'transaction_type' => 'stock in',
                    'qty_in'           => $qtyIn,
                    'beginning_stock'  => $beginningStock,
                    'ending_stock'     => $endingStock,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data stock masuk berhasil disimpan.'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function edit($id)
    {
        $user = auth()->user();
        $stockIn = StockIn::select('id', 'transaction_date', 'note')
            ->with('detail:id,stock_in_id,material_id,quantity')->findOrFail($id);

        $materials = Material::select('id', 'material_name')
            ->orderBy('material_name')->get();

        $qty = $stockIn->detail->pluck('quantity', 'material_id');

        return view('stock.in.edit', compact('user','stockIn','materials','qty'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id'          => 'required|exists:users,id',
            'transaction_date' => 'required|date',
            'note'             => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $materials = collect($request->adjustment ?? []);

            if ($materials->filter(fn($qty) => $qty > 0)->isEmpty()) {
                throw new \Exception('Minimal satu material harus diinput.');
            }

            $stockIn = StockIn::with(['detail', 'histories'])->findOrFail($id);
            $stockIn->update([
                'user_id'          => $request->user_id,
                'transaction_date' => $request->transaction_date,
                'note'             => $request->note,
            ]);

            foreach ($materials as $materialId => $newQty) {
                $newQty = (int) $newQty;
                $material = Material::findOrFail($materialId);
                $detail = $stockIn->detail
                    ->firstWhere('material_id', $materialId);

                $oldQty = $detail?->quantity ?? 0;
                $difference = $newQty - $oldQty;

                if ($difference > 0) {
                    $material->increment('current_stock', $difference);
                } elseif ($difference < 0) {
                    $material->decrement('current_stock', abs($difference));
                }

                if ($detail) {

                    if ($newQty == 0) {

                        $detail->delete();

                        $stockIn->histories()
                            ->where('material_id', $materialId)
                            ->delete();

                    } else {

                        $detail->update([
                            'quantity' => $newQty
                        ]);

                        $history = $stockIn->histories()
                            ->where('material_id', $materialId)
                            ->first();

                        if ($history) {

                            $history->update([
                                'user_id'          => $request->user_id,
                                'history_date'     => $request->transaction_date,
                                'qty_in'           => $newQty,
                                'ending_stock'     => $material->fresh()->current_stock,
                            ]);

                        } else {

                            $stockIn->histories()->create([
                                'user_id'          => $request->user_id,
                                'material_id'      => $materialId,
                                'history_date'     => $request->transaction_date,
                                'transaction_type' => 'stock in',
                                'qty_in'           => $newQty,
                                'beginning_stock'  => $material->current_stock - $newQty,
                                'ending_stock'     => $material->current_stock,
                            ]);
                        }
                    }
                } else {
                    if ($newQty > 0) {
                        StockInDetail::create([
                            'stock_in_id' => $stockIn->id,
                            'material_id' => $materialId,
                            'quantity'    => $newQty,
                        ]);

                        $stockIn->histories()->create([
                            'user_id'          => $request->user_id,
                            'material_id'      => $materialId,
                            'history_date'     => $request->transaction_date,
                            'transaction_type' => 'stock in',
                            'qty_in'           => $newQty,
                            'beginning_stock'  => $material->current_stock - $newQty,
                            'ending_stock'     => $material->current_stock,
                        ]);
                    }
                }
            }

            DB::commit();

            Cache::forget('in');
            Cache::forget('history');
            Cache::forget('material');
            Cache::forget('pembelian');

            Cache::forget('in_' . $stockIn->id);
            Cache::forget('pembelian_' . $stockIn->id);

            return response()->json([
                'success' => true,
                'message' => 'Data stock masuk berhasil diperbarui.'
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    public function destroy($id)
    {
        $stockIn = StockIn::findOrFail($id);
        $stockIn->histories()->delete();
        $stockIn->delete();

        Cache::forget('in');
        Cache::forget('history');
        Cache::forget('material');
        Cache::forget('pembelian');

        Cache::forget('in_' . $stockIn->id);
        Cache::forget('pembelian_' . $stockIn->id);

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil dihapus'
        ]);
    }
}
