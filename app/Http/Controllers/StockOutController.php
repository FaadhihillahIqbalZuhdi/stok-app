<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Menu;
use App\Models\RecipeDetail;
use App\Models\StockHistories;
use App\Models\Usage;
use App\Models\UsageMaterial;
use App\Models\UsageMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Exception;

class StockOutController extends Controller
{
    public function show($id)
    {
        $usage = Usage::with(['user:id,name',
                'menu:id,usage_id,menu_id,quantity',
                'menu.menu:id,menu_name,category',
                'material:id,usage_id,material_id,qty_out',
                'material.material:id,unit_id,material_name',
                'material.material.unit:id,symbol',
            ])->findOrFail($id);

        $categories = [
            'espresso based' => 'Espresso Based',
            'milk based'     => 'Milk Based',
            'fresh drink'    => 'Fresh Drink',
            'manual brew'    => 'Manual Brew',
            'snack'          => 'Snack',
            'food'           => 'Food',
        ];

        $menuGroups = collect($categories)
        ->mapWithKeys(function ($label, $key) use ($usage) {
            $menus = $usage->menu->filter(function ($item) use ($key) {
                return strtolower($item->menu->category) === $key;
            });
            return [$label => $menus];
        });

        return view('stock.out.show', compact('usage', 'menuGroups'));
    }

    public function create()
    {
        $user = auth()->user();
        $menus = Menu::select('id', 'menu_name', 'category')->get();
        $materials = Material::select('id', 'unit_id', 'material_name', 'current_stock')
            ->with('unit:id,symbol')    
            ->get();

        return view('stock.out.create', compact('user', 'menus', 'materials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'usage_date'  => 'required|date',
            'type'        => 'required|in:production,adjustment',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            if ($request->type == 'production') {
                $menus = collect($request->menus ?? [])->filter(fn($qty) => $qty > 0);
                if ($menus->isEmpty()) {
                    throw new \Exception('Minimal satu menu harus diinput.');
                }
            } else {
                $adjustments = collect($request->adjustment ?? [])->filter(fn($qty) => $qty > 0);
                if ($adjustments->isEmpty()) {
                    throw new \Exception('Minimal satu material harus diinput.');
                }
            }

            $usage = Usage::create([
                'user_id'     => $request->user_id,
                'usage_date'  => $request->usage_date,
                'type'        => $request->type,
                'description' => $request->description,
            ]);

            if ($request->type == 'production') {
                $materialOut = [];

                foreach ($request->menus as $menuId => $qtyMenu) {
                    if ($qtyMenu <= 0) {
                        continue;
                    }

                    UsageMenu::create([
                        'usage_id' => $usage->id,
                        'menu_id'  => $menuId,
                        'quantity' => $qtyMenu,
                    ]);

                    $recipes = RecipeDetail::where('menu_id', $menuId)->get();

                    foreach ($recipes as $recipe) {
                        $qtyMaterial = $recipe->quantity * $qtyMenu;
                        $materialOut[$recipe->material_id] = ($materialOut[$recipe->material_id] ?? 0) + $qtyMaterial;
                    }
                }

                foreach ($materialOut as $materialId => $qtyOut) {
                    $material = Material::findOrFail($materialId);
                    $beginningStock = $material->current_stock;

                    if ($beginningStock < $qtyOut) {
                        throw new Exception(
                            "Stok {$material->material_name} tidak mencukupi."
                        );
                    }

                    $endingStock = $beginningStock - $qtyOut;
                    UsageMaterial::create([
                        'usage_id'    => $usage->id,
                        'material_id' => $materialId,
                        'qty_out'     => $qtyOut,
                    ]);

                    $material->update([
                        'current_stock' => $endingStock
                    ]);

                    $usage->histories()->create([
                        'user_id'          => $request->user_id,
                        'material_id'      => $materialId,
                        'history_date'      => $request->usage_date,
                        'transaction_type' => 'production',
                        'qty_out'          => $qtyOut,
                        'beginning_stock'  => $beginningStock,
                        'ending_stock'     => $endingStock,
                    ]);
                }
            }

            if ($request->type == 'adjustment') {
                foreach ($request->adjustment as $materialId => $qtyOut) {
                    if ($qtyOut <= 0) {
                        continue;
                    }

                    $material = Material::findOrFail($materialId);
                    $beginningStock = $material->current_stock;

                    if ($beginningStock < $qtyOut) {
                        throw new Exception(
                            "Stok {$material->material_name} tidak mencukupi."
                        );
                    }

                    $endingStock = $beginningStock - $qtyOut;
                    UsageMaterial::create([
                        'usage_id'    => $usage->id,
                        'material_id' => $materialId,
                        'qty_out'     => $qtyOut,
                    ]);

                    $material->update([
                        'current_stock' => $endingStock
                    ]);

                    $usage->histories()->create([
                        'user_id'          => $request->user_id,
                        'material_id'      => $materialId,
                        'history_date'      => $request->usage_date,
                        'transaction_type' => 'adjustment',
                        'qty_out'          => $qtyOut,
                        'beginning_stock'  => $beginningStock,
                        'ending_stock'     => $endingStock,
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data stock keluar berhasil disimpan.'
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
        $usage = Usage::select('id','user_id','usage_date','type','description')
            ->with([
                'menu:id,usage_id,menu_id,quantity',
                'material:id,usage_id,material_id,qty_out',
            ])->findOrFail($id);

        $menus = Menu::select('id','menu_name','category')
            ->orderBy('category')
            ->orderBy('menu_name')
            ->get();

        $materials = Material::select('id','unit_id','material_name','current_stock')
            ->with('unit:id,symbol')
            ->orderBy('material_name')
            ->get();

        $menuQty = $usage->menu->pluck('quantity', 'menu_id');
        $materialQty = $usage->material->pluck('qty_out', 'material_id');

        return view('stock.out.edit', compact('user','usage','menus','materials','menuQty','materialQty'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id'     => 'required|exists:users,id',
            'usage_date'  => 'required|date',
            'description' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            $usage = Usage::with(['menu','material','histories'])->findOrFail($id);

            foreach ($usage->material as $detail) {
                if ($detail->qty_out <= 0) {
                    continue;
                }
                Material::where('id', $detail->material_id)
                    ->increment('current_stock', $detail->qty_out);
            }

            $usage->update([
                'usage_date'  => $request->usage_date,
                'description' => $request->description,
            ]);
            
            // Production
            if ($usage->type == 'production') {
                $menus = collect($request->menus ?? [])
                    ->filter(fn($qty) => $qty > 0);

                if ($menus->isEmpty()) {
                    throw new Exception(
                        'Minimal satu menu harus diinput.'
                    );
                }

                foreach ($request->menus ?? [] as $menuId => $qtyMenu) {
                    UsageMenu::updateOrCreate(
                        [ 'usage_id' => $usage->id, 'menu_id'  => $menuId, ],
                        [ 'quantity' => $qtyMenu ]
                    );
                }

                $materialOut = [];
                foreach ($menus as $menuId => $qtyMenu) {
                    $recipes = RecipeDetail::where('menu_id', $menuId)->get();

                    foreach ($recipes as $recipe) {
                        $qtyMaterial = $recipe->quantity * $qtyMenu;
                        $materialOut[$recipe->material_id] =
                            ($materialOut[$recipe->material_id] ?? 0)
                            + $qtyMaterial;
                    }
                }

                foreach ($materialOut as $materialId => $qtyOut) {
                    $material = Material::findOrFail($materialId);
                    $beginningStock = $material->current_stock;

                    if ($beginningStock < $qtyOut) {
                        throw new Exception(
                            "Stok {$material->material_name} tidak mencukupi."
                        );
                    }

                    $endingStock = $beginningStock - $qtyOut;
                    $material->update([
                        'current_stock' => $endingStock
                    ]);

                    UsageMaterial::updateOrCreate(
                        [ 'usage_id'    => $usage->id, 'material_id' => $materialId ],
                        [ 'qty_out' => $qtyOut ]
                    );

                    $usage->histories()->updateOrCreate(
                        [ 'material_id' => $materialId ],
                        [
                            'user_id'          => $request->user_id,
                            'history_date'     => $request->usage_date,
                            'transaction_type' => 'production',
                            'qty_out'          => $qtyOut,
                            'beginning_stock'  => $beginningStock,
                            'ending_stock'     => $endingStock,
                        ]
                    );
                }

                foreach ($usage->menu as $menuDetail) {
                    if (!isset($menus[$menuDetail->menu_id])) {
                        $menuDetail->update([
                            'quantity' => 0
                        ]);
                    }
                }

                foreach ($usage->material as $detail) {
                    if (!isset($materialOut[$detail->material_id])) {
                        $detail->update([
                            'qty_out' => 0
                        ]);

                        $history = $usage->histories->where('material_id', $detail->material_id)->first();

                        if ($history) {
                            $material = Material::findOrFail($detail->material_id);
                            $history->update([
                                'history_date'     => $request->usage_date,
                                'transaction_type' => 'production',
                                'qty_out'          => 0,
                                'beginning_stock'  => $material->current_stock,
                                'ending_stock'     => $material->current_stock,
                            ]);
                        }
                    }
                }
            } 
            
            // Adjustment
            else {
                $adjustments = collect($request->adjustment ?? [])
                    ->filter(fn($qty) => $qty > 0);

                if ($adjustments->isEmpty()) {
                    throw new Exception(
                        'Minimal satu material harus diinput.'
                    );
                }

                foreach ($request->adjustment ?? [] as $materialId => $qtyOut) {
                    $material = Material::findOrFail($materialId);

                    if ($qtyOut > 0) {
                        $beginningStock = $material->current_stock;
                        if ($beginningStock < $qtyOut) {
                            throw new Exception(
                                "Stok {$material->material_name} tidak mencukupi."
                            );
                        }

                        $endingStock = $beginningStock - $qtyOut;
                        $material->update([
                            'current_stock' => $endingStock
                        ]);

                        UsageMaterial::updateOrCreate(
                            [ 'usage_id'    => $usage->id, 'material_id' => $materialId ],
                            [ 'qty_out' => $qtyOut ]
                        );

                        $usage->histories()->updateOrCreate(
                            [ 'material_id' => $materialId ],
                            [
                                'user_id'          => $request->user_id,
                                'history_date'     => $request->usage_date,
                                'transaction_type' => 'adjustment',
                                'qty_out'          => $qtyOut,
                                'beginning_stock'  => $beginningStock,
                                'ending_stock'     => $endingStock,
                            ]
                        );
                    } else {
                        UsageMaterial::updateOrCreate(
                            [ 'usage_id'    => $usage->id, 'material_id' => $materialId ],
                            [ 'qty_out' => 0 ]
                        );

                        $usage->histories()->updateOrCreate(
                            [ 'material_id' => $materialId ],
                            [
                                'user_id'          => $request->user_id,
                                'history_date'     => $request->usage_date,
                                'transaction_type' => 'adjustment',
                                'qty_out'          => 0,
                                'beginning_stock'  => $material->current_stock,
                                'ending_stock'     => $material->current_stock,
                            ]
                        );
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Data stock keluar berhasil diperbarui.'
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
        $usage = Usage::with(['material'])->findOrFail($id);
        foreach ($usage->material as $material) {
            $material->material->increment(
                'current_stock', $material->qty_out
            );
        }
        $usage->histories()->delete();
        $usage->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Material berhasil dihapus'
        ]);
    }
}
