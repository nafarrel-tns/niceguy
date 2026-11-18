<?php

namespace Tests\Feature;

use App\Models\User;

class AuthTest extends FundFlowTestCase
{
    public function test_each_role_logs_in_and_lands_on_its_dashboard(): void
    {
        foreach (['student' => '/student/dashboard', 'campus_staff' => '/staff/dashboard', 'admin' => '/admin/dashboard'] as $role => $path) {
            $user = $this->makeUser($role);
            $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect($path);
            $this->post('/logout');
        }
    }

    public function test_invalid_login_is_rejected(): void
    {
        $user = $this->makeUser('student');
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_role_restrictions(): void
    {
        $student = $this->makeUser('student');
        $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($student)->get('/staff/dashboard')->assertForbidden();
        $this->actingAs($this->makeUser('campus_staff'))->get('/admin/verifikasi')->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get('/staff/dashboard')->assertForbidden();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/student/dashboard')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_registration_always_creates_student(): void
    {
        $this->post('/register', ['name' => 'Uji Coba', 'email' => 'baru@example.com', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123', 'role' => 'admin'])
            ->assertRedirect('/student/dashboard');
        $this->assertSame('student', User::where('email', 'baru@example.com')->first()->role);
    }
}
