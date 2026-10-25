<?php

namespace App\Http\Controllers;

use App\Models\EoqCalculation;
use App\Models\EoqHistories;
use App\Models\Material;
use App\Models\Menu;
use App\Models\RecipeDetail;
use App\Models\Usage;
use App\Models\UsageMaterial;
use App\Models\UsageMenu;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UsageController extends Controller
{
    public function index()
    {
        $usage = Cache::rememberForever('usage', function () {
            return Usage::select('id', 'date', 'user_id', 'description')
            ->with(['user:id,name',
                'menus:id,usage_id,sold',
                'materials:id,usage_id,in'])
            ->withSum('menus as menu_sold', 'sold')
            ->get();
        });
        
        return view('usage.index', compact('usage'));
    }

    public function create()
    {
        $user = auth()->user();
        $menus = Menu::select('id', 'name', 'category')->get();
        $materials = Material::select('id', 'name', 'unit', 'stock')->get();

        return view('usage.create', compact('user', 'menus', 'materials'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // 1. CREATE USAGE
            $usage = Usage::create([
                'date' => $request->date,
                'user_id' => $request->user_id,
                'description' => 'Daily Usage',
            ]);

            $materialOut = [];

            // 2. HITUNG PEMAKAIAN DARI MENU
            foreach ($request->menus ?? [] as $menuId => $sold) {
                if ($sold <= 0) continue;

                UsageMenu::create([
                    'usage_id' => $usage->id,
                    'menu_id' => $menuId,
                    'sold' => $sold,
                ]);

                $recipes = RecipeDetail::where('menu_id', $menuId)->get();

                foreach ($recipes as $recipe) {
                    $totalUsed = $recipe->quantity * $sold;

                    $materialOut[$recipe->material_id] =
                        ($materialOut[$recipe->material_id] ?? 0) + $totalUsed;
                }
            }

            // 3. LOOP SEMUA MATERIAL
            $allMaterialIds = Material::pluck('id');

            foreach ($allMaterialIds as $materialId) {

                $stockIn = $request->stock_in[$materialId] ?? 0;
                $stockOut = $materialOut[$materialId] ?? 0;

                // 4. SIMPAN USAGE MATERIAL
                UsageMaterial::create([
                    'usage_id' => $usage->id,
                    'material_id' => $materialId,
                    'in' => $stockIn,
                    'out' => $stockOut,
                ]);

                // 5. UPDATE STOCK MATERIAL
                $material = Material::find($materialId);

                $material->stock = $material->stock + $stockIn - $stockOut;

                $material->daily_usage_max = max(
                    $material->daily_usage_max ?? 0,
                    $stockOut
                );

                $material->daily_usage_avg =
                    $material->daily_usage_avg === null
                        ? $stockOut
                        : ($material->daily_usage_avg + $stockOut) / 2;

                $material->save();

                // =====================================================
                // 6. EOQ CALCULATION (SUDAH PAKAI usage_id)
                // =====================================================

                $eoq = EoqCalculation::create([
                    'usage_id' => $usage->id,
                    'material_id' => $materialId,
                    'demand' => $stockOut,
                    'order_cost' => $material->order_cost ?? 0,
                    'storage_cost' => $material->storage_cost ?? 0,
                ]);

                // EOQ RESULT
                if ($eoq->order_cost > 0 && $eoq->storage_cost > 0) {
                    $eoq->eoq_result = sqrt(
                        (2 * $eoq->demand * $eoq->order_cost) /
                        $eoq->storage_cost
                    );
                }

                // ORDER FREQUENCY
                if ($eoq->eoq_result > 0) {
                    $eoq->order_frequency = ceil(
                        $eoq->demand / $eoq->eoq_result
                    );
                }

                // SAFETY STOCK
                if (
                    $material->daily_usage_max > 0 &&
                    $material->daily_usage_avg > 0 &&
                    $material->lead_time > 0
                ) {
                    $eoq->safety_stock = ceil(
                        ($material->daily_usage_max - $material->daily_usage_avg)
                        * $material->lead_time
                    );
                }

                // REORDER POINT
                if (
                    $material->daily_usage_avg > 0 &&
                    $material->lead_time > 0 &&
                    $eoq->safety_stock !== null
                ) {
                    $eoq->reorder_point =
                        ceil($material->daily_usage_avg * $material->lead_time)
                        + $eoq->safety_stock;
                }

                $eoq->save();

                // =====================================================
                // 7. EOQ HISTORY (PERIODE)
                // =====================================================

                $periode = Carbon::parse($request->date)->format('m/Y');

                // $history = EoqHistories::updateOrCreate(
                //     [
                //         'material_id' => $materialId,
                //         'periode' => $periode,
                //         'usage_id' => $usage->id, // opsional tapi disarankan
                //     ],
                //     [
                //         'demand' => $stockOut
                //     ]
                // );

                // EOQ HISTORY RESULT
                // if ($material->order_cost > 0 && $material->storage_cost > 0) {
                //     $history->eoq_result = sqrt(
                //         (2 * $history->demand * $material->order_cost) /
                //         $material->storage_cost
                //     );
                // }

                // if ($history->eoq_result > 0) {
                //     $history->order_frequency = ceil(
                //         $history->demand / $history->eoq_result
                //     );
                // }

                // if (
                //     $material->daily_usage_max > 0 &&
                //     $material->daily_usage_avg > 0 &&
                //     $material->lead_time > 0
                // ) {
                //     $history->safety_stock = ceil(
                //         ($material->daily_usage_max - $material->daily_usage_avg)
                //         * $material->lead_time
                //     );
                // }

                // if (
                //     $material->daily_usage_avg > 0 &&
                //     $material->lead_time > 0 &&
                //     $history->safety_stock !== null
                // ) {
                //     $history->reorder_point =
                //         ceil($material->daily_usage_avg * $material->lead_time)
                //         + $history->safety_stock;
                // }

                // $history->save();
            }

            DB::commit();

            // 8. CLEAR CACHE
            Cache::forget('usage');
            Cache::forget('material');
            Cache::forget('kontinue');
            Cache::forget('history');

            return response()->json([
                'success' => true,
                'message' => 'Data usage berhasil disimpan'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $usage = Usage::with([
            'user:id,name',
            'menus:id,usage_id,menu_id,sold',
            'menus.menu:id,name,category',
            'materials:id,usage_id,material_id,in,out',
            'materials.material:id,name,unit'
        ])
        ->select('id', 'date', 'user_id', 'description')
        ->findOrFail($id);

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
                $menus = $usage->menus->filter(function ($item) use ($key) {
                    return strtolower($item->menu->category) === $key;
                });
                return [ $label => $menus ];
            });

        $stockInMaterials = $usage->materials
            ->filter(fn($item) => $item->in > 0);

        return view('usage.show', compact('usage', 'menuGroups', 'stockInMaterials'));
    }

    public function edit($id)
    {
        $usage = Usage::with([
            'user:id,name',
            'menus:id,usage_id,menu_id,sold',
            'materials:id,usage_id,material_id,in,out'])
        ->select('id', 'date', 'user_id')
        ->findOrFail($id);

        $menus = Menu::select('id','name','category')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $materials = Material::select('id','name','unit')
            ->orderBy('name')
            ->get();

        $categories = [
            'espresso based' => 'Espresso Based',
            'milk based'     => 'Milk Based',
            'fresh drink'    => 'Fresh Drink',
            'manual brew'    => 'Manual Brew',
            'snack'          => 'Snack',
            'food'           => 'Food',
        ];

        return view('usage.edit',compact('usage','menus','materials','categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'date' => 'required|date',
        ]);

        DB::transaction(function () use ($request, $id) {
            $usage = Usage::findOrFail($id);
            $usage->update([
                'user_id' => $request->user_id,
                'date' => $request->date,
            ]);

            if ($request->has('menus')) {
                foreach ($request->menus as $menuId => $sold) {
                    UsageMenu::updateOrCreate(
                        ['usage_id' => $usage->id,'menu_id' => $menuId,],
                        ['sold' => $sold ?? 0,]
                    );
                }
            }

            if ($request->has('stock_in')) {
                foreach ($request->stock_in as $materialId => $stockIn) {
                    $usageMaterial = UsageMaterial::firstOrNew([
                        'usage_id' => $usage->id,
                        'material_id' => $materialId,
                    ]);

                    $usageMaterial->in = $stockIn ?? 0;
                    if (!$usageMaterial->exists) {
                        $usageMaterial->out = 0;
                    }
                    $usageMaterial->save();
                }
            }
        });

        Cache::forget('usage');
        Cache::forget('material');

        return response()->json([
            'success' => true,
            'message' => 'Data usage berhasil diperbarui.'
        ]);
    }

    public function destroy($id)
    {
        try {
            DB::transaction(function () use ($id) {
                $usage = Usage::findOrFail($id);
                $usage->menus()->delete();
                $usage->materials()->delete();
                $usage->delete();
            });

            Cache::forget('usage');
            Cache::forget('material');
            Cache::forget('kontinue');
            Cache::forget('history');

            return response()->json([
                'success' => true,
                'message' => 'Data usage berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data usage gagal dihapus.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
