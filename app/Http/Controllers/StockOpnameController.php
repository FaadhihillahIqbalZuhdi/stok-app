<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockHistories;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function show($id)
    {
        $opname = Cache::rememberForever('opname_' . $id, function () use ($id) {
            return StockOpname::select('id', 'user_id', 'material_id', 'opname_date', 'system_stock', 'actual_stock', 'difference', 'note')
                ->with(['user:id,name', 'material:id,unit_id,material_name', 'material.unit:id,symbol'])
                ->findOrFail($id);
        });

        return view('stock.opname.show', compact('opname'));
    }

    public function create()
    {
        $user = auth()->user();
        $materials = Material::select('id', 'material_name')->get();

        return view('stock.opname.create', compact('user', 'materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'      => 'required|exists:users,id',
            'material_id'  => 'required|exists:materials,id',
            'opname_date'  => 'required|date',
            'actual_stock' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $material = Material::findOrFail($request->material_id);
            $systemStock = $material->current_stock;
            $actualStock = $request->actual_stock;

            $difference = $systemStock - $actualStock;
            $note = abs($difference) <= 1 ? 'Sesuai' : 'Tidak Sesuai';

            $stockOpname = StockOpname::create([
                'user_id'       => $request->user_id,
                'material_id'   => $request->material_id,
                'opname_date'   => $request->opname_date,
                'system_stock'  => $systemStock,
                'actual_stock'  => $actualStock,
                'difference'    => $difference,
                'note'          => $note,
            ]);

            if ($difference != 0) {
                $material->update([
                    'current_stock' => $actualStock
                ]);

                $stockOpname->histories()->create([
                    'user_id' => $request->user_id,
                    'material_id' => $material->id,
                    'history_date' => $request->opname_date,
                    'transaction_type' => 'stock opname',
                    'qty_in' => $difference < 0 ? abs($difference) : 0,
                    'qty_out' => $difference > 0 ? $difference : 0,
                    'beginning_stock' => $systemStock,
                    'ending_stock' => $actualStock,
                    'note' => 'Penyesuaian stok hasil stock opname'
                ]);
            }

            DB::commit();

            Cache::forget('opname');
            Cache::forget('history');

            return response()->json([
                'success' => true,
                'message' => 'Data stock opname berhasil disimpan.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function edit($id)
    {
        $user = auth()->user();
        $stockOpname = StockOpname::select('id', 'material_id', 'opname_date', 'system_stock', 'actual_stock', 'difference')
            ->with([
                'material:id,material_name'
            ])->findOrFail($id);

        $materials = Material::select('id', 'material_name')->orderBy('material_name')->get();

        return view('stock.opname.edit', compact( 'user', 'stockOpname', 'materials' ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'opname_date'  => 'required|date',
            'actual_stock' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $stockOpname = StockOpname::with('histories')->findOrFail($id);
            $material = Material::findOrFail($stockOpname->material_id);

            $material->update([
                'current_stock' => $stockOpname->system_stock
            ]);

            $systemStock = $stockOpname->system_stock;
            $actualStock = $request->actual_stock;

            $difference = $systemStock - $actualStock;
            $note = abs($difference) <= 1 ? 'Sesuai' : 'Tidak Sesuai';

            $material->update([
                'current_stock' => $actualStock
            ]);

            $stockOpname->update([
                'opname_date'  => $request->opname_date,
                'actual_stock' => $actualStock,
                'difference'   => $difference,
                'note'         => $note,
            ]);

            $history = $stockOpname->histories()->first();
            if ($history) {
                 $history->update([
                    'history_date'    => $request->opname_date,
                    'qty_in'          => $difference < 0 ? abs($difference) : 0,
                    'qty_out'         => $difference > 0 ? $difference : 0,
                    'beginning_stock' => $systemStock,
                    'ending_stock'    => $actualStock,
                ]);
            }

            DB::commit();

            Cache::forget('opname');
            Cache::forget('opname_'.$id);
            Cache::forget('history');
            Cache::forget('material');

            return response()->json([
                'success' => true,
                'message' => 'Stock opname berhasil diperbarui.'
            ]);

        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ],422);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $stockOpname = StockOpname::findOrFail($id);
            $stockOpname->material->update([
                'current_stock' => $stockOpname->system_stock
            ]);

            $stockOpname->histories()->delete();
            $stockOpname->delete();

            DB::commit();

            Cache::forget('opname');
            Cache::forget('history');
            Cache::forget('material');

            return response()->json([
                'success' => true,
                'message' => 'Stock Opname berhasil dihapus.'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
