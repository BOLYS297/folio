<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_password_settings(): void
    {
        $this->get('/admin/password')->assertRedirect();
        $this->put('/admin/password')->assertRedirect();
    }

    public function test_admin_can_change_password_and_sign_in_again(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/password')->assertOk()->assertSee('Mot de passe actuel');
        $this->put('/admin/password', [
            'current_password' => 'password',
            'password' => 'new password 123',
            'password_confirmation' => 'new password 123',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->assertAuthenticatedAs($user);
        $this->post('/admin/logout');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'new password 123'])->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_changes_leave_password_untouched(): void
    {
        $user = User::factory()->create();
        $hash = $user->password;
        $this->actingAs($user);
        $valid = ['current_password' => 'password', 'password' => 'new password 123', 'password_confirmation' => 'new password 123'];
        foreach (['current_password' => 'wrong', 'password_confirmation' => 'mismatch', 'password' => 'short'] as $field => $value) {
            $this->put('/admin/password', [$field => $value] + $valid)
                ->assertSessionHasErrors($field === 'current_password' ? $field : 'password');
        }
        $this->assertSame($hash, $user->refresh()->password);
    }
}
