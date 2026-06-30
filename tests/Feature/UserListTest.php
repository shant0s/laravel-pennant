<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserListTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_page_lists_registered_users(): void
    {
        $user = User::factory()->create([
            'name' => 'Taylor Otwell',
            'email' => 'taylor@example.com',
        ]);

        $this->actingAs($user)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('Users')
            ->assertSee('Taylor Otwell')
            ->assertSee('taylor@example.com');
    }
}
