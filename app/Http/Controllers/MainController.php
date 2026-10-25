<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\EoqCalculation;
use App\Models\Material;
use App\Models\Menu;
use App\Models\Recommendation;
use App\Models\StockHistories;
use App\Models\StockIn;
use App\Models\StockInDetail;
use App\Models\StockOpname;
use App\Models\Unit;
use App\Models\Usage;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MainController extends Controller
{
    public function master($menu = 'category')
    {
        $search = request('search');
        switch ($menu) {
            case 'material':
                $category = request('category');
                $categories = Category::select('id', 'name')->orderBy('name')->get();

                $data = Material::select('id', 'category_id', 'unit_id', 'material_code', 'material_name', 'purchase_price', 'current_stock')
                    ->with(['category:id,name', 'unit:id,name'])
                    ->when(!empty($search), function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('material_name', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->when($category, function ($q) use ($category) {
                        $q->where('category_id', $category);
                    })
                    ->get();
                break;
            case 'category':
                $data = Category::select('id', 'name', 'holding_percentage')
                    ->when(!empty($search), function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('name', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->get();
                break;
            case 'unit':
                $data = Unit::select('id', 'name', 'symbol')
                    ->when(!empty($search), function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('name', 'like', "%{$word}%")
                                    ->orWhere('symbol', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->get();
                break;
            case 'menu':
                $category = request('category');
                $categories = [
                    'espresso based' => 'Espresso Based',
                    'milk based' => 'Milk Based',
                    'fresh drink' => 'Fresh Drink',
                    'manual brew' => 'Manual Brew',
                    'snack' => 'Snack',
                    'food' => 'Food',
                ];
                
                $data = Menu::select('id', 'menu_code', 'menu_name', 'category', 'selling_price')
                    ->when(!empty($search), function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('menu_name', 'like', "%{$word}%")
                                    ->orWhere('menu_code', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->when($category, function ($q) use ($category) {
                        $q->where('category', $category);
                    })
                    ->get();
                break;

            default:
                abort(404);
        }

        return view('master.index', ['menu' => $menu, 'data' => $data, 'categories' => $categories ?? collect(), 'createRoute' => route("$menu.create")]);
    }

    public function stock($menu = 'in')
    {
        $search = request('search');
        switch ($menu) {
            case 'out':
                $user = request('user');
                $users = User::select('id', 'name')->orderBy('name')->get();

                $data = Usage::select('id', 'user_id', 'usage_date', 'type')
                    ->with([
                        'user:id,name',
                        'menu:id,usage_id,menu_id,quantity',
                        'menu.menu:id,menu_name',
                        'material:id,usage_id,material_id,qty_out',
                        'material.material:id,material_name'
                    ])
                    ->when(!empty($search), function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('type', 'like', "%{$word}%")
                                ->orWhere('usage_date', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->when($user, function ($q) use ($user) {
                        $q->where('user_id', $user);
                    })
                    ->paginate(10);
                break;
            case 'in':
                $user = request('user');
                $users = User::select('id', 'name')->orderBy('name')->get();
                
                $data = StockIn::select('id', 'user_id', 'transaction_code', 'transaction_date')
                ->with([
                    'user:id,name', 
                    'detail:id,stock_in_id,material_id,quantity', 
                    'detail.material:id'])
                ->withCount('detail')
                ->withSum('detail', 'quantity')
                ->when(!empty($search), function ($q) use ($search) {
                    $keywords = explode(' ', trim($search));

                    $q->where(function ($q2) use ($keywords) {
                        foreach ($keywords as $word) {
                            $q2->orWhere('transaction_date', 'like', "%{$word}%")
                            ->orWhere('transaction_code', 'like', "%{$word}%");
                        }
                    });
                })
                ->when($user, function ($q) use ($user) {
                    $q->where('user_id', $user);
                })
                ->paginate(10);
                break;
            case 'opname':
                $material = request('material');
                $materials = Material::select('id', 'material_name')->orderBy('material_name')->get();

                $data = StockOpname::select('id', 'user_id', 'material_id', 'opname_date', 'system_stock', 'actual_stock', 'difference', 'note')
                    ->with(['user:id,name', 'material:id,unit_id,material_name,current_stock', 'material.unit:id,symbol'])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('opname_date', 'like', "%{$word}%")
                                    ->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($material, function ($q) use ($material) {
                        $q->where('material_id', $material);
                    })
                    ->paginate(10);
                break;
            case 'history':
                $material = request('material');
                $materials = Material::select('id', 'material_name')->orderBy('material_name')->get();

                $data = StockHistories::select('id', 'material_id', 'history_date', 'transaction_type', 'qty_in', 'qty_out', 'beginning_stock', 'ending_stock')
                    ->with(['material:id,unit_id,material_name', 'material.unit:id,symbol'])
                    ->orderBy('history_date', 'asc')
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('history_date', 'like', "%{$word}%")
                                    ->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($material, function ($q) use ($material) {
                        $q->where('material_id', $material);
                    })
                    ->paginate(10);
                break;

            default:
                abort(404);
        }

        return view('stock.index', ['menu' => $menu, 'data' => $data, 'users' => $users ?? collect(), 'materials' => $materials ?? collect(),'createRoute' => $menu !== 'history' ? route("$menu.create") : null]);
    }

    public function analisis($menu = 'eoq')
    {
        $lastPeriod = EoqCalculation::max('periode');
        $search = request('search');

        switch ($menu) {
            case 'eoq':
                $periode = request('periode');
                $periods = EoqCalculation::select('periode')->distinct()->orderBy('periode', 'desc')->get();

                $data = EoqCalculation::select('id', 'material_id', 'periode', 'demand', 'eoq', 'order_frequency')
                    ->with([
                        'material:id,unit_id,material_name,ordering_cost,holding_cost',
                        'material.unit:id,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($periode, function ($q) use ($periode) {
                        $q->where('periode', $periode);
                    })
                    ->paginate(10);
                break;
            case 'safety':
                $periode = request('periode');
                $periods = EoqCalculation::select('periode')->distinct()->orderBy('periode', 'desc')->get();

                $data = EoqCalculation::select('id', 'material_id', 'periode', 'avg_daily_usage', 'max_daily_usage', 'safety_stock')
                    ->with([
                        'material:id,unit_id,material_name,lead_time', 
                        'material.unit:id,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($periode, function ($q) use ($periode) {
                        $q->where('periode', $periode);
                    })
                    ->paginate(10);
                break;
            case 'reorder':
                $periode = request('periode');
                $periods = EoqCalculation::select('periode')->distinct()->orderBy('periode', 'desc')->get();

                $data = EoqCalculation::select('id', 'material_id', 'periode', 'avg_daily_usage', 'safety_stock', 'reorder_point')
                    ->with([
                        'material:id,unit_id,material_name,lead_time', 
                        'material.unit:id,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($periode, function ($q) use ($periode) {
                        $q->where('periode', $periode);
                    })
                    ->paginate(10);
                break;
            case 'status':
                $data = EoqCalculation::select('id', 'material_id', 'periode', 'safety_stock', 'reorder_point')
                    ->where('periode', $lastPeriod)
                    ->with([
                        'material:id,unit_id,material_name,current_stock',
                        'material.unit:id,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->paginate(10);
                break;
            case 'rekomendasi':
                $status = request('status');
                $stated = Recommendation::select('status')->distinct()->orderBy('status', 'desc')->get();

                $data = EoqCalculation::select('id', 'material_id', 'periode', 'eoq', 'reorder_point')
                    ->where('periode', $lastPeriod)
                    ->with([
                        'recommendation:id,eoq_calculation_id,recommended_qty,status',
                        'material:id,unit_id,material_name,current_stock',
                        'material.unit:id,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($status, function ($q) use ($status) {
                        $q->whereHas('recommendation', function ($query) use ($status) {
                            $query->where('status', $status);
                        });
                    })
                    ->paginate(10);
                break;

            default:
                abort(404);
        }

        return view('analisis.index', ['menu' => $menu, 'data' => $data, 'periods' => $periods ?? collect(), 'stated' => $stated ?? collect()]);
    }

    public function laporan($menu = 'persediaan')
    {
        $search = request('search');
        switch ($menu) {
            case 'persediaan':
                $unit = request('unit');
                $units = Unit::select('id', 'name')->distinct()->orderBy('name', 'desc')->get();

                $data = Material::select('id', 'unit_id', 'material_code', 'material_name', 'current_stock', 'purchase_price')
                    ->with([
                        'currentEoq:id,material_id,periode,safety_stock',
                        'unit:id,name,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('material_code', 'like', "%{$word}%")
                                ->orWhere('material_name', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->when($unit, function ($q) use ($unit) {
                        $q->whereHas('unit', function ($query) use ($unit) {
                            $query->where('unit_id', $unit);
                        });
                    })
                    ->paginate(10);
                break;
            case 'pembelian':
                $user = request('user');
                $users = User::select('id', 'name')->orderBy('name')->get();

                $data = StockIn::select('id', 'user_id', 'transaction_code', 'transaction_date')
                    ->with([
                        'user:id,name',
                        'detail:id,stock_in_id,material_id,quantity',
                        'detail.material:id,purchase_price'
                    ])
                    ->withCount('detail')
                    ->withSum('detail', 'quantity')
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('transaction_code', 'like', "%{$word}%")
                                ->orWhere('transaction_date', 'like', "%{$word}%");
                            }
                        });
                    })
                    ->when($user, function ($q) use ($user) {
                        $q->where('user_id', $user);
                    })
                    ->paginate(10);

                $data->getCollection()->transform(function ($stockIn) {
                    $stockIn->total_value = $stockIn->detail->sum(function ($detail) {
                        return ($detail->quantity / 1000) * $detail->material->purchase_price;
                    });

                    return $stockIn;
                });
                break;
            case 'pemakaian':
                $usage = request('usage');
                $usages = Usage::select('type')->distinct()->orderBy('type')->get();

                $data = Usage::select('id', 'user_id', 'usage_date', 'type')
                    ->with([
                        'user:id,name',
                        'menu:id,usage_id,menu_id,quantity',
                        'menu.menu:id,menu_name',
                        'material:id,usage_id,material_id,qty_out',
                        'material.material:id,unit_id,material_name',
                        'material.material.unit:id,name,symbol'
                    ])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhere('usage_date', 'like', "%{$word}%")
                                ->orWhereHas('user', function ($user) use ($word) {
                                        $user->where('name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($usage, function ($q) use ($usage) {
                        $q->where('type', $usage);
                    })
                    ->paginate(10);
                break;
            case 'penyesuaian':
                $date = request('date');
                $dates = StockOpname::select('opname_date')->distinct()->orderBy('opname_date')->get();

                $data = StockOpname::select('id', 'user_id', 'material_id', 'opname_date', 'system_stock', 'actual_stock', 'difference', 'note')
                    ->with(['user:id,name', 'material:id,unit_id,material_code,material_name', 'material.unit:id,symbol'])
                    ->when($search, function ($q) use ($search) {
                        $keywords = explode(' ', trim($search));

                        $q->where(function ($q2) use ($keywords) {
                            foreach ($keywords as $word) {
                                $q2->orWhereHas('material', function ($material) use ($word) {
                                        $material->where('material_name', 'like', "%{$word}%");
                                    });
                            }
                        });
                    })
                    ->when($date, function ($q) use ($date) {
                        $q->where('opname_date', $date);
                    })
                    ->paginate(10);
                break;

            default:
                abort(404);
        }

        return view('laporan.index', ['menu' => $menu, 'data' => $data, 'units' => $units ?? collect(), 'users' => $users ?? collect(), 'usages' => $usages ?? collect(), 'dates' => $dates ?? collect()]);
    }
}