<?php

namespace Tests\Feature;

use App\Models\ExpenditureReport;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ReportTest extends FundFlowTestCase
{
    public function test_staff_creates_report_as_pending_and_ignores_forged_status(): void
    {
        Storage::fake('local');
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();

        $this->actingAs($staff)->post('/staff/laporan', [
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
    {
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();
        $this->makeReport($sector, $staff, 'verified', 100000, 'Laporan Terverifikasi X');
        $this->makeReport($sector, $staff, 'pending', 100000, 'Laporan Pending Y');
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
    }
}
