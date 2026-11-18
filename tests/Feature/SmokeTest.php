<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;

class SmokeTest extends FundFlowTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function loginAs(string $email): static
    {
        return $this->actingAs(User::where('email', $email)->firstOrFail());
    }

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
    }
}
