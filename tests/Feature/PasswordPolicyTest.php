<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_page_shows_the_password_strength_requirements(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Password strength')
            ->assertSee('At least 14 characters')
            ->assertSee('One lowercase letter')
            ->assertSee('One uppercase letter')
            ->assertSee('One number')
            ->assertSee('One special character')
            ->assertSee('password-strength.js');
    }

    public function test_registration_rejects_a_password_that_does_not_meet_the_policy(): void
    {
        $this->from(route('register'))->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'usage_mode' => 'individual',
            'password' => 'alllowercase123',
            'password_confirmation' => 'alllowercase123',
        ])->assertRedirect(route('register'))
            ->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_registration_accepts_a_password_that_meets_the_policy(): void
    {
        $password = 'StrongPass123!';

        $this->post(route('register'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'usage_mode' => 'individual',
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertTrue(Hash::check($password, User::where('email', 'test@example.com')->firstOrFail()->password));
    }

    public function test_profile_password_change_requires_at_least_fourteen_characters(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->from(route('profile'))->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'ShortPass12!',
            'password_confirmation' => 'ShortPass12!',
        ])->assertRedirect(route('profile'))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
