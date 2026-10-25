<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UnitController extends Controller
{
    public function show($id)
    {
        $unit = Cache::rememberForever('unit_' . $id, function () use ($id) {
            return Unit::select('id', 'name', 'symbol')
                ->findOrFail($id);
        });

        return view('master.unit.show', compact('unit'));
    }

    public function create()
    {
        return view('master.unit.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'symbol' => 'required|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            Unit::create([
                'name' => $request->name,
                'symbol' => $request->symbol,
            ]);

            DB::commit();

            Cache::forget('unit');

            return response()->json([
                'success' => true,
                'message' => 'Data unit berhasil disimpan.'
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
        $unit = Unit::select('id', 'name', 'symbol')
            ->findOrFail($id);

        return view('master.unit.edit', compact('unit'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'symbol' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $unit = Unit::findOrFail($id);
            $unit->update([
                'name' => $request->name,
                'symbol' => $request->symbol,
            ]);

            DB::commit();

            Cache::forget('unit');
            Cache::forget('unit_' . $id);

            return response()->json([
                'success' => true,
                'message' => 'Data unit berhasil diupdate'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();

        Cache::forget('unit');
        Cache::forget('unit_' . $id);

        return response()->json([
            'success' => true,
            'message' => 'Unit berhasil dihapus'
        ]);
    }
}
