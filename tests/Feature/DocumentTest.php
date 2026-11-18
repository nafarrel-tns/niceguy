<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class DocumentTest extends FundFlowTestCase
{
    public function test_invalid_uploads_are_rejected(): void
    {
        Storage::fake('local');
        $staff = $this->makeUser('campus_staff');
        $sector = $this->makeSector();
        $base = ['title' => 'Judul valid', 'facility_sector_id' => $sector->id, 'vendor_name' => 'Vendor', 'amount' => 1000];

        $this->actingAs($staff)->post('/staff/laporan', $base + ['receipt' => UploadedFile::fake()->create('x.txt', 10, 'text/plain')])->assertSessionHasErrors('receipt');
        $this->actingAs($staff)->post('/staff/laporan', $base + ['receipt' => UploadedFile::fake()->create('besar.pdf', 6000, 'application/pdf')])->assertSessionHasErrors('receipt');
        $this->actingAs($staff)->post('/staff/laporan', $base)->assertSessionHasErrors('receipt');
    }

    private function reportWithFile(string $status)
    {
        Storage::fake('local');
        $owner = $this->makeUser('campus_staff');
        $r = $this->makeReport($this->makeSector(), $owner, $status);
        Storage::disk('local')->put('receipts/uji.pdf', '%PDF-1.4 uji');
        $r->receipt_document = 'receipts/uji.pdf';
        $r->save();
        return [$r, $owner];
    }

    public function test_pending_document_is_private(): void
    {
        [$r, $owner] = $this->reportWithFile('pending');
        $this->get("/laporan/{$r->id}/dokumen")->assertForbidden();
        $this->actingAs($this->makeUser('student'))->get("/laporan/{$r->id}/dokumen")->assertForbidden();
        $this->actingAs($this->makeUser('campus_staff'))->get("/laporan/{$r->id}/dokumen")->assertForbidden();
        $this->actingAs($owner)->get("/laporan/{$r->id}/dokumen")->assertOk();
        $this->actingAs($this->makeUser('admin'))->get("/laporan/{$r->id}/dokumen")->assertOk();
    }

    public function test_verified_document_is_public_and_path_not_exposed(): void
    {
        [$r] = $this->reportWithFile('verified');
        $this->get("/laporan/{$r->id}/dokumen")->assertOk();
        $this->get("/laporan/{$r->id}")->assertOk()->assertDontSee('receipts/uji.pdf');
    }
}
