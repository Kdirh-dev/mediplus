<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_on_ne_peut_pas_s_inscrire_comme_administrateur(): void
    {
        $this->post('/register', [
            'name' => 'Intrus', 'email' => 'intrus@example.com', 'role' => 'admin',
            'password' => 'password', 'password_confirmation' => 'password',
        ])->assertSessionHasErrors('role');

        $this->assertDatabaseMissing('users', ['email' => 'intrus@example.com']);
    }

    public function test_seul_un_administrateur_gere_les_utilisateurs_et_les_pharmacies(): void
    {
        foreach (['client', 'pharmacien'] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/admin/users')->assertForbidden();
            $this->actingAs($user)->get('/admin/pharmacies')->assertForbidden();
            $this->actingAs($user)->delete("/admin/users/{$user->id}")->assertForbidden();
        }

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/users')->assertOk();
        $this->actingAs($admin)->get('/admin/pharmacies')->assertOk();
    }

    public function test_un_client_n_accede_pas_aux_stocks(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'client']))->get('/pharmacien/stocks')->assertForbidden();
    }
}
