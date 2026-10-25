<?php

namespace App\Http\Controllers;

use App\Services\EOQService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EOQController extends Controller
{
    public function calculate(EOQService $service)
    {
        $result = $service->calculate();

        if ($result['status'] !== 'success') {
            return response()->json([
                'status'  => $result['status'],
                'message' => $result['message']
            ], 422);
        }

        return response()->json([
            'status'  => 'success',
            'message' => $result['message']
        ]);
    }
}
