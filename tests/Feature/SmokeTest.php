<?php

namespace Tests\Feature;

<<<<<<< HEAD
use App\Models\ExpenditureReport;
use App\Models\FacilityReview;
use App\Models\FacilitySector;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/** Menjelajahi seluruh halaman tiap peran dan menjalankan alur form utama. */
=======
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
class SmokeTest extends FundFlowTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
<<<<<<< HEAD
        Storage::fake('local');
    }

    private function as(string $email): static
=======
    }

    private function loginAs(string $email): static
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    {
        return $this->actingAs(User::where('email', $email)->firstOrFail());
    }

<<<<<<< HEAD
    public function test_every_public_page_renders(): void
    {
        $verified = ExpenditureReport::verified()->first();
        $urls = [
            '/', '/transparansi', '/laporan', '/laporan?view=record', '/laporan?q=komputer', '/laporan?q=FF-0001',
            '/laporan?sector=1&from=2026-01-01&to=2026-12-31&min=1000&max=999999999999&sort=amount_desc',
            '/laporan?q=tidakadahasilnyaaa', '/sektor', '/sektor?q=lab&sort=realisasi', '/sektor?filter=ulasan&sort=rating',
            '/sektor/1', '/sektor/2?sort=highest', '/sektor/3?sort=lowest', '/tentang', '/login', '/register',
            "/laporan/{$verified->id}",
        ];
        foreach ($urls as $u) {
            $this->get($u)->assertOk();
        }
        $this->get('/laporan?q=tidakadahasilnyaaa')->assertSee('Tidak ada hasil');
        // /laporan adalah halaman sendiri (bukan redirect) dan beda dari /transparansi.
        $this->get('/laporan')->assertOk()->assertSee('Setiap laporan, tercatat.');
        $this->get('/transparansi')->assertOk()->assertSee('Transparansi, dalam angka.');
        // Tautan lama dengan filter diarahkan ke direktori laporan.
        $this->get('/transparansi?q=komputer')->assertRedirect('/laporan?q=komputer');
        $this->get('/laporan/99999')->assertNotFound();
        $this->get('/sektor/99999')->assertNotFound();
    }

    public function test_student_pages_and_review_flow(): void
    {
        foreach (['/student/dashboard', '/student/ulasan', '/student/ulasan/saya', '/student/profil'] as $u) {
            $this->as('mhs1@fundflow.test')->get($u)->assertOk();
        }
        $mine = FacilityReview::where('user_id', User::where('email', 'mhs1@fundflow.test')->first()->id)->first();
        $this->as('mhs1@fundflow.test')->get("/student/ulasan/saya/{$mine->id}")->assertOk();
        $other = FacilityReview::where('user_id', '!=', $mine->user_id)->first();
        $this->as('mhs1@fundflow.test')->get("/student/ulasan/saya/{$other->id}")->assertForbidden();
        $this->as('mhs1@fundflow.test')->get('/sektor/1')->assertOk()->assertSee('Tulis ulasan');
        $this->as('mhs1@fundflow.test')->put('/student/profil', ['name' => 'Nama Baru', 'email' => 'mhs1@fundflow.test'])->assertSessionHasNoErrors();
        $this->assertSame('Nama Baru', User::where('email', 'mhs1@fundflow.test')->first()->name);
        $this->as('mhs1@fundflow.test')->put('/student/profil', ['name' => 'Nama Baru', 'email' => 'mhs1@fundflow.test', 'current_password' => 'password123', 'password' => 'katasandibaru1', 'password_confirmation' => 'katasandibaru1'])->assertSessionHasNoErrors();
        $this->assertTrue(\Hash::check('katasandibaru1', User::where('email', 'mhs1@fundflow.test')->first()->password));
    }

    public function test_staff_full_flow_create_edit_resubmit_json_upload(): void
    {
        foreach (['/staff/dashboard', '/staff/laporan', '/staff/laporan?status=pending&q=wi-fi&sort=amount_desc', '/staff/laporan/create', '/staff/profil'] as $u) {
            $this->as('staff1@fundflow.test')->get($u)->assertOk();
        }
        $payload = fn ($file) => ['title' => 'Pembelian proyektor kelas', 'facility_sector_id' => 3, 'vendor_name' => 'PT Visual', 'amount' => 12500000, 'receipt' => $file];

        // validasi via JSON (dipakai unggahan dengan progres)
        $this->as('staff1@fundflow.test')->postJson('/staff/laporan', ['title' => 'x'])->assertStatus(422)->assertJsonValidationErrors(['title', 'receipt']);
        // sukses via JSON
        $res = $this->as('staff1@fundflow.test')->postJson('/staff/laporan', $payload(UploadedFile::fake()->create('nota.png', 40, 'image/png')));
        $res->assertOk()->assertJsonStructure(['redirect']);
        $r = ExpenditureReport::latest('id')->first();
        $this->assertSame('pending', $r->status);
        $this->as('staff1@fundflow.test')->get("/staff/laporan/{$r->id}")->assertOk()->assertSee($r->reference);
        $this->as('staff1@fundflow.test')->get("/staff/laporan/{$r->id}/edit")->assertOk();
        $this->as('staff2@fundflow.test')->get("/staff/laporan/{$r->id}")->assertForbidden();

        // ubah pending
        $this->as('staff1@fundflow.test')->put("/staff/laporan/{$r->id}", ['title' => 'Proyektor kelas (revisi)', 'facility_sector_id' => 3, 'vendor_name' => 'PT Visual', 'amount' => 13000000])->assertRedirect();
        $this->assertSame('Proyektor kelas (revisi)', $r->fresh()->title);

        // ditolak -> diperbaiki -> kembali pending
        $rejected = ExpenditureReport::where('status', 'rejected')->first();
        $owner = User::find($rejected->user_id);
        $this->actingAs($owner)->get("/staff/laporan/{$rejected->id}/edit")->assertOk()->assertSee('Ditolak');
        $this->actingAs($owner)->put("/staff/laporan/{$rejected->id}", ['title' => $rejected->title, 'facility_sector_id' => $rejected->facility_sector_id, 'vendor_name' => $rejected->vendor_name, 'amount' => $rejected->amount, 'receipt' => UploadedFile::fake()->create('baru.pdf', 80, 'application/pdf')])->assertRedirect();
        $rejected->refresh();
        $this->assertSame('pending', $rejected->status);
        $this->assertNull($rejected->rejection_reason);
    }

    public function test_admin_pages_and_workflows(): void
    {
        foreach ([
            '/admin/dashboard', '/admin/verifikasi', '/admin/verifikasi?status=pending&sort=amount_desc&q=wi-fi&sector=2&min=1&max=999999999999&from=2026-01-01&to=2026-12-31',
            '/admin/ulasan', '/admin/ulasan?status=approved', '/admin/ulasan?status=rejected', '/admin/ulasan?status=all',
            '/admin/sektor', '/admin/sektor/create', '/admin/sektor/1/edit', '/admin/pengguna', '/admin/pengguna?q=mhs&role=student', '/admin/profil',
        ] as $u) {
            $this->as('admin@fundflow.test')->get($u)->assertOk();
        }
        foreach (ExpenditureReport::all() as $r) {
            $this->as('admin@fundflow.test')->get("/admin/verifikasi/{$r->id}")->assertOk();
        }

        // sektor CRUD + pembatasan hapus
        $this->as('admin@fundflow.test')->post('/admin/sektor', ['sector_name' => 'Kantin', 'description' => 'Uji', 'total_allocated_budget' => 250000000])->assertRedirect('/admin/sektor');
        $new = FacilitySector::where('sector_name', 'Kantin')->first();
        $this->as('admin@fundflow.test')->put("/admin/sektor/{$new->id}", ['sector_name' => 'Kantin Pusat', 'description' => 'Uji 2', 'total_allocated_budget' => 300000000])->assertRedirect();
        $this->assertEquals(300000000, $new->fresh()->total_allocated_budget);
        $this->as('admin@fundflow.test')->post('/admin/sektor', ['sector_name' => 'Kantin Pusat', 'total_allocated_budget' => 1])->assertSessionHasErrors('sector_name');
        $this->as('admin@fundflow.test')->delete('/admin/sektor/1')->assertSessionHas('error');
        $this->assertNotNull(FacilitySector::find(1));
        $this->as('admin@fundflow.test')->delete("/admin/sektor/{$new->id}")->assertRedirect('/admin/sektor');
        $this->assertNull(FacilitySector::find($new->id));

        // peran pengguna
        $student = User::where('email', 'mhs2@fundflow.test')->first();
        $this->as('admin@fundflow.test')->put("/admin/pengguna/{$student->id}/role", ['role' => 'campus_staff'])->assertSessionHasNoErrors();
        $this->assertSame('campus_staff', $student->fresh()->role);
        $this->as('admin@fundflow.test')->put("/admin/pengguna/{$student->id}/role", ['role' => 'superuser'])->assertSessionHasErrors('role');
        $admin = User::where('email', 'admin@fundflow.test')->first();
        $this->as('admin@fundflow.test')->put("/admin/pengguna/{$admin->id}/role", ['role' => 'student'])->assertForbidden();
    }

    public function test_document_viewer_and_home_with_real_document(): void
    {
        $staff = User::where('email', 'staff1@fundflow.test')->first();
        $this->actingAs($staff)->post('/staff/laporan', ['title' => 'Pengadaan proyektor', 'facility_sector_id' => 3, 'vendor_name' => 'PT Visual', 'amount' => 5000000, 'receipt' => UploadedFile::fake()->create('b.jpg', 40, 'image/jpeg')]);
        $r = ExpenditureReport::latest('id')->first();
        $this->as('admin@fundflow.test')->post("/admin/verifikasi/{$r->id}/approve")->assertRedirect();
        auth()->logout();

        $this->get('/')->assertOk()->assertSee('Pengadaan proyektor');
        $this->get("/laporan/{$r->id}")->assertOk()->assertSee('Layar penuh')->assertDontSee($r->receipt_document);
        $this->get("/laporan/{$r->id}/dokumen")->assertOk();
        $this->get("/laporan/{$r->id}/dokumen?download=1")->assertOk()->assertHeader('content-disposition');
        $this->get('/transparansi')->assertSee('Pengadaan proyektor');
    }

    public function test_assets_exist_and_layout_uses_local_files(): void
    {
        $html = $this->get('/')->getContent();
        foreach (['css/app.css', 'js/fundflow.js', 'vendor/alpine.min.js', 'vendor/gsap.min.js', 'vendor/chart.umd.js'] as $a) {
            $this->assertStringContainsString($a, $html);
            $this->assertFileExists(public_path($a));
        }
        foreach (['fonts/manrope-latin-wght-normal.woff2', 'fonts/instrument-serif-latin-400-normal.woff2'] as $f) {
            $this->assertFileExists(public_path($f));
        }
        $this->assertStringNotContainsString('cdn.', $html);
=======
    public function test_public_pages_render(): void
    {
        foreach (['/', '/transparansi', '/sektor', '/sektor/1', '/tentang', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_student_and_staff_basic_pages_render(): void
    {
        foreach (['/student/dashboard', '/student/ulasan', '/student/ulasan/saya', '/student/profil'] as $url) {
            $this->loginAs('mhs1@fundflow.test')->get($url)->assertOk();
        }

        foreach (['/staff/dashboard', '/staff/laporan', '/staff/laporan/create', '/staff/profil'] as $url) {
            $this->loginAs('staff1@fundflow.test')->get($url)->assertOk();
        }
    }

    public function test_admin_can_review_incoming_data_but_advanced_menus_are_not_ready(): void
    {
        foreach (['/admin/dashboard', '/admin/verifikasi', '/admin/ulasan', '/admin/profil'] as $url) {
            $this->loginAs('admin@fundflow.test')->get($url)->assertOk();
        }

        foreach (['/admin/sektor', '/admin/pengguna'] as $url) {
            $this->loginAs('admin@fundflow.test')->get($url)->assertNotFound();
        }
>>>>>>> 58f1ec2033cc128e7920d59326b41b4a5d0e7aca
    }
}
