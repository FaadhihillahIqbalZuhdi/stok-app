<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function show($id)
    {
        $category = Category::select('id', 'name', 'holding_percentage')
            ->findOrFail($id);

        return view('master.category.show', compact('category'));
    }

    public function create()
    {
        return view('master.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'holding_percentage' => 'required|numeric|max:50',
        ]);

        DB::beginTransaction();
        try {
            Category::create([
                'name' => $request->name,
                'holding_percentage' => $request->holding_percentage,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data kategori berhasil disimpan.'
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
        $category = Category::select('id', 'name', 'holding_percentage')
            ->findOrFail($id);

        return view('master.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'holding_percentage' => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $category = Category::findOrFail($id);
            $category->update([
                'name' => $request->name,
                'holding_percentage' => $request->holding_percentage,
            ]);

            $materials = Material::where('category_id', $category->id)->get();
            foreach ($materials as $material) {
                $holdingCost = $material->purchase_price * ($request->holding_percentage / 100);
                $material->update([
                    'holding_cost' => $holdingCost,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data kategori berhasil diupdate'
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
        $category = Category::findOrFail($id);
        $category->delete();

        Cache::forget('category');
        Cache::forget('category_' . $id);

        return response()->json([
            'success' => true,
            'message' => 'Kategori berhasil dihapus'
        ]);
    }
}
