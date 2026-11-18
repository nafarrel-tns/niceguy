<?php

namespace Tests\Feature;

use App\Models\ExpenditureReport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportTest extends FundFlowTestCase
{
    public function test_staff_can_submit_a_basic_report_and_it_starts_as_pending(): void
    {
        Storage::fake('local');
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();

        $this->actingAs($staff)->post('/staff/laporan', [
            'title' => 'Pembelian proyektor kelas',
            'facility_sector_id' => $sector->id,
            'vendor_name' => 'PT Uji',
            'amount' => 5000000,
            'status' => 'verified',
            'user_id' => 999,
            'receipt' => UploadedFile::fake()->create('nota.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $report = ExpenditureReport::firstOrFail();
        $this->assertSame('pending', $report->status);
        $this->assertSame($staff->id, $report->user_id);
        Storage::disk('local')->assertExists($report->receipt_document);
    }

    public function test_staff_can_only_see_their_own_report_detail(): void
    {
        $owner = $this->makeUser('campus_staff');
        $other = $this->makeUser('campus_staff');
        $report = $this->makeReport($this->makeSector(), $owner);

        $this->actingAs($owner)->get("/staff/laporan/{$report->id}")->assertOk();
        $this->actingAs($other)->get("/staff/laporan/{$report->id}")->assertForbidden();
    }

    public function test_admin_can_view_report_queue_but_cannot_yet_decide_it(): void
    {
        $admin = $this->makeUser('admin');
        $report = $this->makeReport($this->makeSector(), $this->makeUser('campus_staff'));

        $this->actingAs($admin)->get('/admin/verifikasi')->assertOk();
        $this->actingAs($admin)->get("/admin/verifikasi/{$report->id}")->assertOk();
        $this->actingAs($admin)->post("/admin/verifikasi/{$report->id}/approve")->assertNotFound();
        $this->actingAs($admin)->post("/admin/verifikasi/{$report->id}/reject")->assertNotFound();
        $this->assertSame('pending', $report->fresh()->status);
    }

    public function test_public_transparency_only_shows_verified_reports(): void
    {
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();
        $this->makeReport($sector, $staff, 'verified', 100000, 'Laporan Terverifikasi X');
        $this->makeReport($sector, $staff, 'pending', 100000, 'Laporan Pending Y');

        $this->get('/transparansi')->assertOk()
            ->assertSee('Laporan Terverifikasi X')
            ->assertDontSee('Laporan Pending Y');
    }
}
