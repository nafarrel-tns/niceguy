<?php

namespace App\Services;

use App\Models\ExpenditureReport;
use App\Models\FacilitySector;

class FinancialService
{
    /** Realisasi = verified / alokasi x 100. Aman untuk alokasi 0. */
    public static function pct(float $verified, float $allocated): float
    {
        return $allocated > 0 ? round($verified / $allocated * 100, 2) : 0.0;
    }

    public function overview(): array
    {
        $allocated = (float) FacilitySector::sum('total_allocated_budget');
        $verified = (float) ExpenditureReport::verified()->sum('amount');

        return [
            'allocated' => $allocated,
            'verified' => $verified,
            'remaining' => $allocated - $verified,
            'realization' => self::pct($verified, $allocated),
            'verified_count' => ExpenditureReport::verified()->count(),
            'pending_count' => ExpenditureReport::where('status', 'pending')->count(),
            'rejected_count' => ExpenditureReport::where('status', 'rejected')->count(),
            'sector_count' => FacilitySector::count(),
            'last_update' => ExpenditureReport::verified()->max('verified_at'),
        ];
    }
}
