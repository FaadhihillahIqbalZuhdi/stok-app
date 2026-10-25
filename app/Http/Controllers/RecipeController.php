<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Menu;
use App\Models\RecipeDetail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RecipeController extends Controller
{
    public function create()
    {
        $menu = Menu::select('id', 'menu_name', 'category', 'selling_price', 'description')
            ->get();

        return view('master.menu.create', compact('menu'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_name' => 'required|string|max:255',
            'category' => 'required|in:espresso based,milk based,fresh drink,manual brew,snack,food',
            'selling_price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $lastMenu = Menu::latest('id')->first();
        if ($lastMenu) {
            $lastNumber = (int) substr($lastMenu->menu_code, 3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        $menuCode = 'MN' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        DB::beginTransaction();
        try {
            Menu::create([
                'menu_code' => $menuCode,
                'menu_name' => $request->menu_name,
                'category' => $request->category,
                'selling_price' => $request->selling_price,
                'description' => $request->description,
            ]);

            DB::commit();

            Cache::forget('menu');

            return response()->json([
                'success' => true,
                'message' => 'Data menu berhasil disimpan.'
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
        $menu = Menu::findOrFail($id);
        $menu->delete();

        Cache::forget('menu');
        Cache::forget('menu_' . $id);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil dihapus'
        ]);
    }

    public function show($id)
    {
        $recipe = Menu::with([
            'recipeDetails:id,menu_id,material_id,quantity',
            'recipeDetails.material:id,unit_id,material_name',
            'recipeDetails.material.unit:id,symbol'
        ])->select('id', 'menu_code', 'menu_name', 'category', 'selling_price', 'description')->findOrFail($id);

        $categories = [
            'espresso based' => 'Espresso Based',
            'milk based' => 'Milk Based',
            'fresh drink' => 'Fresh Drink',
            'manual brew' => 'Manual Brew',
            'snack' => 'Snack',
            'food' => 'Food',
        ];

        return view('master.menu.recipe.show', compact('recipe', 'categories'));
    }

    public function createRecipe($id)
    {
        $menu = Menu::select('id', 'menu_name')
            ->findOrFail($id);

        $usedMaterialIds = RecipeDetail::where('menu_id', $id)
            ->pluck('material_id');

        $materials = Material::select('id', 'material_name', 'unit_id')
            ->with('unit:id,name')
            ->whereNotIn('id', $usedMaterialIds)
            ->get();

        return view('master.menu.recipe.create', compact('menu', 'materials'));
    }

    public function storeRecipe(Request $request, $id)
    {
        $request->validate([
            'materials' => 'required|array|min:1',
            'materials.*.material_id' => 'required|exists:materials,id',
            'materials.*.quantity' => 'required|numeric|min:0.01',
        ]);

        $menu = Menu::select('id')->findOrFail($id);

        foreach ($request->materials as $item) {
            RecipeDetail::create([
                'menu_id' => $menu->id,
                'material_id' => $item['material_id'],
                'quantity' => $item['quantity'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Recipe berhasil disimpan'
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'menu_name' => 'required|string|max:255',
            'category' => 'required|string',
            'selling_price' => 'required|numeric',
            'description' => 'nullable|string',
        ]);

        $menu = Menu::findOrFail($id);
        $menu->update([
            'menu_name' => $request->menu_name,
            'category' => $request->category,
            'selling_price' => $request->selling_price,
            'description' => $request->description,
        ]);

        Cache::forget('menu');
        Cache::forget('menu_' . $id);

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil diperbarui'
        ]);
    }

    public function destroyRecipe($id)
    {
        $recipe = RecipeDetail::findOrFail($id);
        $recipe->delete();

        return response()->json([
            'success' => true,
            'message' => 'Recipe berhasil dihapus'
        ]);
    }
}
