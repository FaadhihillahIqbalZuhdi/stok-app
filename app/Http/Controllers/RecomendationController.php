<?php

namespace App\Http\Controllers;

use App\Models\EoqCalculation;
use App\Models\EoqHistories;
use Illuminate\Support\Facades\Cache;

class RecomendationController extends Controller
{
    public function index()
    {
        $kontinue = Cache::rememberForever('kontinue', function () {
            return EoqCalculation::with('material:id,name,unit,stock')
            ->select('id', 'material_id', 'demand', 'order_cost', 'storage_cost', 'eoq_result', 'order_frequency', 'safety_stock', 'reorder_point')
            ->get();
        });

        $history = Cache::rememberForever('history', function () {
            return EoqHistories::with([
                'material:id,name,unit,stock',
                ])
            ->select('id', 'material_id', 'demand', 'eoq_result', 'order_frequency', 'safety_stock', 'reorder_point')
            ->get();
        });

        return view('recomendation.index', compact('kontinue', 'history'));
    }
}
