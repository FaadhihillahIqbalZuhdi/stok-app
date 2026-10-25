<?php

namespace App\Http\Controllers;

use App\Models\StockHistories;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class StockHistoryController extends Controller
{
    public function show($id)
    {
        return view('stock.history.show');
    }
}
