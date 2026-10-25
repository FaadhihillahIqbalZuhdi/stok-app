<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EoqCalculation;
use App\Models\Material;
use App\Models\Menu;
use App\Models\StockIn;
use App\Models\StockOpname;
use App\Models\Usage;
use App\Models\UsageMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', now()->format('Y-m'));
        try {
            $startDate = Carbon::createFromFormat('Y-m', $periode)
                ->startOfMonth();
            $endDate = Carbon::createFromFormat('Y-m', $periode)
                ->endOfMonth();
        } catch (\Exception $e) {
            $periode = now()->format('Y-m');
            $startDate = now()->startOfMonth();
            $endDate = now()->endOfMonth();
        }

        $totalMaterial = Material::count();
        $totalMenu = Menu::count();
        $totalCategory = Category::count();

        $totalStockIn = StockIn::whereBetween('transaction_date', [$startDate, $endDate])->count();
        $totalUsage = Usage::whereBetween('usage_date', [$startDate, $endDate])->count();

        $inventoryValue = Material::all()->sum(function ($item) {
            return $item->current_stock * $item->purchase_price / 1000;
        });

        $lastPeriod = EoqCalculation::max('periode');
        $lowStock = EoqCalculation::where('periode', $lastPeriod)
            ->with('material')
            ->get()
            ->filter(function ($item) {
                return $item->material &&
                    $item->material->current_stock <= $item->safety_stock;
            });

        $needOrder = EoqCalculation::where('periode', $lastPeriod)
            ->with('material')
            ->get()
            ->filter(function ($item) {
                return $item->material &&
                    $item->material->current_stock <= $item->reorder_point;
            });

        $latestStockIn = StockIn::whereBetween('transaction_date', [$startDate, $endDate])
            ->latest('transaction_date')
            ->take(2)
            ->get();

        
        $latestUsage = Usage::whereBetween('usage_date', [$startDate, $endDate])
            ->latest('usage_date')
            ->take(3)
            ->get();

        $latestOpname = StockOpname::whereBetween('opname_date', [$startDate, $endDate])
            ->latest('opname_date')
            ->take(1)
            ->get();

        $stockIn = StockIn::join('stock_in_details','stock_ins.id','=','stock_in_details.stock_in_id')
            ->selectRaw('DATE(stock_ins.transaction_date) as date')
            ->selectRaw('SUM(stock_in_details.quantity) as total')
            ->whereBetween(
                'stock_ins.transaction_date',
                [$startDate, $endDate]
            )
            ->groupBy(DB::raw('DATE(stock_ins.transaction_date)'))
            ->orderBy('date')
            ->get();

        $stockInChart = [
            'labels' => $stockIn->pluck('date')->toArray(),
            'data' => $stockIn->pluck('total')->toArray(),
        ];

        $usage = UsageMaterial::join('usages','usage_materials.usage_id','=','usages.id')
            ->selectRaw('DATE(usages.usage_date) as date')
            ->selectRaw('SUM(usage_materials.qty_out) as total')
            ->whereBetween(
                'usages.usage_date',
                [$startDate, $endDate]
            )
            ->groupBy(DB::raw('DATE(usages.usage_date)'))
            ->pluck('total', 'date');

        $labels = [];
        $data = [];

        foreach (CarbonPeriod::create($startDate, $endDate) as $date) {
            $formatted = $date->format('Y-m-d');
            $labels[] = $formatted;
            $data[] = $usage[$formatted] ?? 0;
        }

        $usageChart = ['labels' => $labels, 'data' => $data,];

        return view('dashboard', compact(
            'totalMaterial','totalMenu','totalCategory','totalStockIn','totalUsage','inventoryValue','lowStock','needOrder',
            'latestStockIn','latestUsage','latestOpname','stockInChart','usageChart','periode','startDate','endDate'
        ));
    }
}
