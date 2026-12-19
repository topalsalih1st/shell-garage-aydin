<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class US03ProfileAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_profile_and_addresses(): void
    {
        $this->get(route('profile.index'))->assertRedirect(route('login'));
        $this->get(route('adreslerim.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.index'));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_view_address_book(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('adreslerim.index'));

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('profile.update'), [
            'name' => 'Salih Topal',
            'email' => $user->email,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('users', [
            'user_id' => $user->user_id,
            'name' => 'Salih Topal',
        ]);
    }
}