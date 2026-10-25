<?php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\StockIn;
use App\Models\Usage;
use App\Models\StockOpname;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\LaporanExport;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    private function getData($menu)
    {
        switch ($menu) {
            case 'persediaan':
                return Material::select('id', 'unit_id', 'material_code', 'material_name', 'current_stock', 'purchase_price')
                ->with([
                    'currentEoq:id,material_id,periode,safety_stock',
                    'unit:id,name,symbol'
                ])
                ->get();

            case 'pembelian':
                $stockIns = StockIn::select('id', 'user_id', 'transaction_code', 'transaction_date')
                    ->with([
                        'user:id,name',
                        'detail:id,stock_in_id,material_id,quantity',
                        'detail.material:id,unit_id,material_name,purchase_price',
                        'detail.material.unit:id,symbol'
                    ])
                    ->withCount('detail')
                    ->get();
                return $stockIns->transform(function ($stockIn) {
                    $stockIn->total_value = $stockIn->detail->sum(function ($detail) {
                        return ($detail->quantity / 1000)
                            * $detail->material->purchase_price;
                    });
                    return $stockIn;
                });

            case 'pemakaian':
                return Usage::select('id', 'user_id', 'usage_date', 'type', 'description')
                ->with([
                    'user:id,name',
                    'menu:id,usage_id,menu_id,quantity',
                    'menu.menu:id,menu_name',
                    'material:id,usage_id,material_id,qty_out',
                    'material.material:id,unit_id,material_name',
                    'material.material.unit:id,name,symbol'
                ])->get();

            case 'penyesuaian':
                return StockOpname::with([
                    'user',
                    'material.unit'
                ])->get();

            default:
                abort(404);
        }
    }

    public function exportPdf($menu)
    {
        $data = $this->getData($menu);

        $pdf = Pdf::loadView(
            "laporan.$menu.pdf",
            compact('menu', 'data')
        );

        return $pdf->download("laporan_$menu.pdf");
    }

    public function exportExcel($menu)
    {
        $data = $this->getData($menu);

        return Excel::download(
            new LaporanExport($menu, $data),
            "laporan_$menu.xlsx"
        );
    }

    public function pembelianShow($id)
    {
        $stockIn = Cache::rememberForever('pembelian_'.$id, function () use ($id) {
            return StockIn::select('id','user_id','transaction_code','transaction_date','note')
                ->with([
                    'user:id,name',
                    'detail:id,stock_in_id,material_id,quantity',
                    'detail.material:id,unit_id,material_name',
                    'detail.material.unit:id,symbol'
                ])->findOrFail($id);
        });

        return view('laporan.pembelian.show', compact('stockIn'));
    }

    public function pemakaianShow($id)
    {
        $usage = Cache::rememberForever('pemakaian_' . $id, function () use ($id) {
            return Usage::with(['user:id,name',
                'menu:id,usage_id,menu_id,quantity',
                'menu.menu:id,menu_name,category',
                'material:id,usage_id,material_id,qty_out',
                'material.material:id,unit_id,material_name',
                'material.material.unit:id,symbol',
            ])->findOrFail($id);
        });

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

        return view('laporan.pemakaian.show', compact('usage', 'menuGroups'));
    }

    public function previewExcel($menu)
    {
        $data = $this->getData($menu);

        return view("laporan.$menu.excel", compact('menu', 'data'));
    }

    public function previewPdf($menu)
    {
        $data = $this->getData($menu);

        return view("laporan.$menu.pdf", compact('menu', 'data'));
    }
}
