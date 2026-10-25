<?php

namespace App\Services;

use Carbon\Carbon;
use App\Models\Material;
use App\Models\Recommendation;
use App\Models\EOQCalculation;

class EOQService
{
    public function calculate(): array
    {
        // Carbon::setTestNow('2026-07-31');
        
        $today = Carbon::today();
        $periode = $today->format('Y-m');
        $month = $today->month;
        $year = $today->year;

        // if (!$today->isLastOfMonth()) {
        //     return [
        //         'status' => 'warning',
        //         'message' => 'Perhitungan EOQ hanya dapat dilakukan pada akhir bulan.'
        //     ];
        // }

        $materials = Material::with(['unit','category','usageMaterials.usage'])->get();

        if ($materials->isEmpty()) {
            return [
                'status' => 'error',
                'message' => 'Belum terdapat data material.'
            ];
        }

        foreach ($materials as $material) {
            $this->calculateMaterial($material, $month, $year, $periode);
        }

        return [
            'status' => 'success',
            'message' => 'Perhitungan EOQ berhasil dilakukan.'
        ];
    }

    private function calculateMaterial(Material $material, int $month, int $year, string $periode): void
    {
        $demand = $this->calculateDemand($material, $month, $year);
        if ($demand <= 0) {
            return;
        }

        $dailyUsage = $this->calculateDailyUsage($material, $month, $year);
        $eoq = $this->calculateEOQ($demand, $material->ordering_cost, $material->holding_cost);

        $safetyStock = max(0, ($dailyUsage['maximum'] - $dailyUsage['average']) * $material->lead_time);
        $reorderPoint = ($dailyUsage['average'] * $material->lead_time) + $safetyStock;

        $result = [
            'demand' => $demand,
            'avg_daily_usage' => $dailyUsage['average'],
            'max_daily_usage' => $dailyUsage['maximum'],
            'eoq' => $eoq['eoq'],
            'order_frequency' => $eoq['frequency'],
            'safety_stock' => ceil($safetyStock),
            'reorder_point' => ceil($reorderPoint)
        ];

        $eoqCalculation = $this->saveEOQ($material, $periode, $result);
        $this->generateRecommendation($material, $eoqCalculation, $result);
    }

    private function calculateDemand(Material $material, int $month, int $year): int
    {
        return (int) $material->usageMaterials
        ->filter(function ($usageMaterial) use ($month, $year) {

            if (!$usageMaterial->usage) {
                return false;
            }

            return Carbon::parse($usageMaterial->usage->usage_date)->month == $month &&
                Carbon::parse($usageMaterial->usage->usage_date)->year == $year;
        })
        ->sum('qty_out');
    }

    private function calculateDailyUsage(Material $material, int $month, int $year): array
    {
        $dailyUsage = $material->usageMaterials
            ->filter(function ($usageMaterial) use ($month, $year) {

                if (!$usageMaterial->usage) {
                    return false;
                }

                return Carbon::parse($usageMaterial->usage->usage_date)->month == $month &&
                    Carbon::parse($usageMaterial->usage->usage_date)->year == $year;
            })

            ->groupBy(function ($usageMaterial) {
                return Carbon::parse($usageMaterial->usage->usage_date)->format('Y-m-d');
            });

        $dailyTotals = $dailyUsage->map(function ($items) {
            return $items->sum('qty_out');
        });

        return [
            'average' => round($dailyTotals->count() ? $dailyTotals->avg() : 0, 2),
            'maximum' => round($dailyTotals->count() ? $dailyTotals->max() : 0, 2)
        ];
    }

    private function calculateEOQ(int $demand, float $orderingCost, float $holdingCost): array
    {
        if ($holdingCost <= 0) {
            return [
                'eoq' => 0,
                'frequency' => 0
            ];
        }

        $eoq = sqrt(2 * $demand * $orderingCost / $holdingCost);
        return [
            'eoq' => round($eoq, 2),
            'frequency' => $eoq > 0 ? round($demand / $eoq, 2) : 0
        ];
    }

    private function saveEOQ(Material $material, string $periode, array $result): EOQCalculation
    {
        return EOQCalculation::updateOrCreate(
        [
            'material_id' => $material->id,
            'periode' => $periode,
        ],
        [
            'demand' => $result['demand'],
            'avg_daily_usage' => $result['avg_daily_usage'],
            'max_daily_usage' => $result['max_daily_usage'],
            'eoq' => $result['eoq'],
            'order_frequency' => $result['order_frequency'],
            'safety_stock' => $result['safety_stock'],
            'reorder_point' => $result['reorder_point']

        ]);
    }

    private function generateRecommendation(Material $material, EOQCalculation $eoqCalculation, array $result): void
    {
        $needPurchase = $material->current_stock <= $result['reorder_point'];
        Recommendation::updateOrCreate(
        [
            'eoq_calculation_id' => $eoqCalculation->id
        ],
        [
            'material_id' => $material->id,
            'recommended_qty' => $needPurchase ? ceil($result['eoq']) : 0,
            'status' => $needPurchase ? 'purchase' : 'safe',
        ]);
    }
}