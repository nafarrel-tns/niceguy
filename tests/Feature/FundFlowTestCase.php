<?php

namespace Tests\Feature;

use App\Models\ExpenditureReport;
use App\Models\FacilitySector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class FundFlowTestCase extends TestCase
{
    use RefreshDatabase;

    protected function makeUser(string $role): User
    {
        $u = User::factory()->create();
        $u->role = $role;
        $u->save();
        return $u;
    }

    protected function makeSector(float $budget = 1000000, string $name = 'Sektor Uji'): FacilitySector
    {
        return FacilitySector::create(['sector_name' => $name, 'description' => 'Uji', 'total_allocated_budget' => $budget]);
    }

    protected function makeReport(FacilitySector $sector, User $staff, string $status = 'pending', float $amount = 100000, string $title = 'Laporan uji'): ExpenditureReport
    {
        $r = new ExpenditureReport(['facility_sector_id' => $sector->id, 'title' => $title, 'vendor_name' => 'Vendor Uji', 'amount' => $amount]);
        $r->user_id = $staff->id;
        $r->status = $status;
        if ($status === 'verified') {
            $r->verified_at = now();
        }
        $r->save();
        return $r;
    }
}
