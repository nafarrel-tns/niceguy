<?php

namespace Tests\Feature;

use App\Models\FacilitySector;
use App\Models\FacilityReview;
use App\Services\FinancialService;
use Database\Seeders\DatabaseSeeder;

class FinancialTest extends FundFlowTestCase
{
    public function test_seeded_totals_match_expected_demo_values(): void
    {
        $this->seed(DatabaseSeeder::class);
        $o = app(FinancialService::class)->overview();
        $this->assertEquals(4000000000, $o['allocated']);
        $this->assertEquals(867500000, $o['verified']);
        $this->assertEquals(3132500000, $o['remaining']);
        $this->assertEquals(21.69, $o['realization']);
        $this->assertSame(5, $o['verified_count']);
    }

    public function test_pending_and_rejected_are_excluded(): void
    {
        $staff = $this->makeUser('campus_staff');
        $s = $this->makeSector(1000);
        $this->makeReport($s, $staff, 'verified', 200);
        $this->makeReport($s, $staff, 'pending', 300);
        $this->makeReport($s, $staff, 'rejected', 400);
        $s = FacilitySector::withStats()->find($s->id);
        $this->assertEquals(200, $s->verified);
        $this->assertEquals(800, $s->remaining);
        $this->assertEquals(20.0, $s->realization);
    }

    public function test_zero_budget_and_empty_data_are_safe(): void
    {
        $s = FacilitySector::withStats()->find($this->makeSector(0)->id);
        $this->assertEquals(0.0, $s->realization);
        $this->assertNull($s->rating);
        $this->assertEquals(0, $s->verified);
        $this->get('/')->assertOk();
        $this->get('/transparansi')->assertOk();
    }

    public function test_only_approved_reviews_count_toward_rating(): void
    {
        $student = $this->makeUser('student');
        $s = $this->makeSector();
        foreach ([[5, 'approved'], [1, 'pending'], [1, 'rejected'], [3, 'approved']] as [$rating, $status]) {
            $r = new FacilityReview(['facility_sector_id' => $s->id, 'rating' => $rating, 'review_comment' => 'Komentar uji coba']);
            $r->user_id = $student->id; $r->status = $status; $r->save();
        }
        $s = FacilitySector::withStats()->find($s->id);
        $this->assertEquals(4.0, $s->rating);
        $this->assertSame(2, (int) $s->approved_count);
    }
}
