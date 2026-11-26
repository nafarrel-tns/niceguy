<?php

namespace Tests\Feature;

use App\Models\ExpenditureReport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportTest extends FundFlowTestCase
{
<<<<<<< HEAD
    public function test_staff_creates_report_as_pending_and_ignores_forged_status(): void
=======
    public function test_staff_can_submit_a_basic_report_and_it_starts_as_pending(): void
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    {
        Storage::fake('local');
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();

        $this->actingAs($staff)->post('/staff/laporan', [
<<<<<<< HEAD
            'title' => 'Pembelian proyektor', 'facility_sector_id' => $sector->id, 'vendor_name' => 'PT Uji', 'amount' => 5000000,
            'status' => 'verified', 'user_id' => 999,
            'receipt' => UploadedFile::fake()->create('nota.pdf', 100, 'application/pdf'),
        ])->assertRedirect();

        $r = ExpenditureReport::first();
        $this->assertSame('pending', $r->status);
        $this->assertSame($staff->id, $r->user_id);
        Storage::disk('local')->assertExists($r->receipt_document);
    }

    public function test_staff_cannot_verify(): void
    {
        $staff = $this->makeUser('campus_staff');
        $r = $this->makeReport($this->makeSector(), $staff);
        $this->actingAs($staff)->post("/admin/verifikasi/{$r->id}/approve")->assertForbidden();
        $this->assertSame('pending', $r->fresh()->status);
    }

    public function test_admin_approves_and_cannot_approve_twice(): void
    {
        $admin = $this->makeUser('admin');
        $r = $this->makeReport($this->makeSector(), $this->makeUser('campus_staff'));

        $this->actingAs($admin)->post("/admin/verifikasi/{$r->id}/approve")->assertRedirect();
        $r->refresh();
        $this->assertSame('verified', $r->status);
        $this->assertSame($admin->id, $r->verified_by);
        $this->assertNotNull($r->verified_at);

        $this->actingAs($admin)->post("/admin/verifikasi/{$r->id}/approve")->assertSessionHasErrors('status');
    }

    public function test_admin_rejects_only_with_reason(): void
    {
        $admin = $this->makeUser('admin');
        $r = $this->makeReport($this->makeSector(), $this->makeUser('campus_staff'));

        $this->actingAs($admin)->post("/admin/verifikasi/{$r->id}/reject", ['reason' => ''])->assertSessionHasErrors('reason');
        $this->assertSame('pending', $r->fresh()->status);

        $this->actingAs($admin)->post("/admin/verifikasi/{$r->id}/reject", ['reason' => 'Dokumen tidak lengkap'])->assertRedirect();
        $this->assertSame('rejected', $r->fresh()->status);
        $this->assertSame('Dokumen tidak lengkap', $r->fresh()->rejection_reason);
    }

    public function test_public_sees_verified_reports_only(): void
=======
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
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    {
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();
        $this->makeReport($sector, $staff, 'verified', 100000, 'Laporan Terverifikasi X');
        $this->makeReport($sector, $staff, 'pending', 100000, 'Laporan Pending Y');
<<<<<<< HEAD
        $this->makeReport($sector, $staff, 'rejected', 100000, 'Laporan Ditolak Z');

        $this->get('/laporan')->assertOk()->assertSee('Laporan Terverifikasi X')->assertDontSee('Laporan Pending Y')->assertDontSee('Laporan Ditolak Z');
        $this->get('/transparansi')->assertOk()->assertDontSee('Laporan Pending Y')->assertDontSee('Laporan Ditolak Z');
        $pending = ExpenditureReport::where('status', 'pending')->first();
        $this->get("/laporan/{$pending->id}")->assertNotFound();
    }

    public function test_verified_report_cannot_be_edited(): void
    {
        $staff = $this->makeUser('campus_staff');
        $r = $this->makeReport($this->makeSector(), $staff, 'verified');
        $this->actingAs($staff)->get("/staff/laporan/{$r->id}/edit")->assertForbidden();
=======

        $this->get('/transparansi')->assertOk()
            ->assertSee('Laporan Terverifikasi X')
            ->assertDontSee('Laporan Pending Y');
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    }
}
