<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileEmailRestrictionTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_update_changes_name_but_keeps_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'email-lama@example.com',
            'role' => 'employee',
        ]);

        $response = $this->actingAs($user)->put('/profile', [
            'name' => 'Nama Baru',
            'email' => 'email-baru@example.com',
        ]);

        $response->assertRedirect('/profile');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nama Baru',
            'email' => 'email-lama@example.com',
        ]);

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
            'email' => 'email-baru@example.com',
        ]);
    }

    public function test_guest_sees_admin_contact_instruction_on_forgot_password_page(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertOk();
        $response->assertSee('Hubungi admin sistem');
    }

    public function test_forgot_password_post_returns_method_not_allowed(): void
    {
        $this->post('/forgot-password')->assertStatus(405);
    }

    public function test_profile_edit_page_shows_admin_note_and_no_otp_text(): void
    {
        $user = User::factory()->create(['role' => 'employee']);

        $response = $this->actingAs($user)->get('/profile/edit');

        $response->assertOk();
        $response->assertSee('Untuk mengubah email, hubungi admin.');
        $response->assertDontSee('OTP');
    }
}
