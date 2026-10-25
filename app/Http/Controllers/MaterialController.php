<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MaterialController extends Controller
{
    public function show($id)
    {
        $material = Cache::rememberForever('material_' . $id, function () use ($id) {
            return Material::select('id', 'category_id', 'unit_id', 'material_code', 'material_name', 'current_stock', 'purchase_price', 'lead_time', 'ordering_cost', 'holding_cost', 'description')
                ->with('category:id,name', 'unit:id,symbol')
                ->findOrFail($id);
        });

        return view('master.material.show', compact('material'));
    }

    public function create()
    {
        $categories = Category::select('id', 'name')->orderBy('name')->get();
        $units = Unit::select('id', 'name')->orderBy('name')->get();

        return view('master.material.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|numeric|max:255',
            'unit_id' => 'required|numeric|max:255',
            'material_name' => 'required|string|max:50',
            'purchase_price' => 'required|numeric|min:0',
            'lead_time' => 'required|integer|min:0',
            'ordering_cost' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $lastMaterial = Material::latest('id')->first();
        if ($lastMaterial) {
            $lastNumber = (int) substr($lastMaterial->material_code, 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $materialCode = 'MAT' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        $category = Category::findOrFail($request->category_id);
        $holdingCost = $request->purchase_price * ($category->holding_percentage / 100);

        DB::beginTransaction();
        try {
            Material::create([
                'category_id' => $request->category_id,
                'unit_id' => $request->unit_id,
                'material_code' => $materialCode,
                'material_name' => $request->material_name,
                'purchase_price' => $request->purchase_price,
                'lead_time' => $request->lead_time,
                'ordering_cost' => $request->ordering_cost,
                'holding_cost' => $holdingCost,
                'description' => $request->description,
            ]);

            DB::commit();

            Cache::forget('material');

            return response()->json([
                'success' => true,
                'message' => 'Data material berhasil disimpan.'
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
        $material = Material::select('id', 'category_id', 'unit_id', 'material_name', 'purchase_price', 'lead_time', 'ordering_cost', 'description')
            ->with('category:id,name', 'unit:id,name')
            ->findOrFail($id);

        $categories = Category::select('id', 'name')->get();
        $units = Unit::select('id', 'name')->get();

        return view('master.material.edit', compact('material', 'categories', 'units'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|numeric',
            'unit_id' => 'required|numeric',
            'material_name' => 'required|string',
            'purchase_price' => 'required|numeric',
            'lead_time' => 'required|integer',
            'ordering_cost' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $material = Material::findOrFail($id);
            $category = Category::findOrFail($request->category_id);
            $holdingCost = $request->purchase_price * ($category->holding_percentage / 100);

            $material->update([
                'category_id' => $request->category_id,
                'unit_id' => $request->unit_id,
                'material_name' => $request->material_name,
                'purchase_price' => $request->purchase_price,
                'lead_time' => $request->lead_time,
                'ordering_cost' => $request->ordering_cost,
                'holding_cost' => $holdingCost,
                'description' => $request->description,
            ]);

            DB::commit();

            Cache::forget('material');
            Cache::forget('material_' . $id);

            return response()->json([
                'success' => true,
                'message' => 'Data material berhasil diupdate'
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
        $material = Material::findOrFail($id);
        $material->delete();

        Cache::forget('material');
        Cache::forget('material_' . $id);

        return response()->json([
            'success' => true,
            'message' => 'Material berhasil dihapus'
        ]);
    }
}
