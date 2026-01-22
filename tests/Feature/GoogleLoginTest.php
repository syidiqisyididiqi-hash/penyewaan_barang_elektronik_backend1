<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test Google login with new user
     */
    public function test_google_login_creates_new_user()
    {
        $response = $this->postJson('/api/google-login', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'google_id' => '1234567890'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'success',
                'user' => [
                    'name' => 'John Doe',
                    'email' => 'john@example.com',
                    'role' => 'pelanggan'
                ]
            ])
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'email', 'role'],
                'message'
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'john@example.com',
            'google_id' => '1234567890',
            'role' => 'pelanggan'
        ]);

        // Check email is verified
        $user = User::where('email', 'john@example.com')->first();
        $this->assertNotNull($user->email_verified_at);
    }

    /**
     * Test Google login with existing user
     */
    public function test_google_login_with_existing_user()
    {
        $existingUser = User::create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'pelanggan'
        ]);

        $response = $this->postJson('/api/google-login', [
            'name' => 'Jane Doe Updated',
            'email' => 'jane@example.com',
            'google_id' => '0987654321'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'message' => 'success',
                'user' => [
                    'id' => $existingUser->id,
                    'email' => 'jane@example.com'
                ]
            ]);

        // Google ID should be updated
        $this->assertDatabaseHas('users', [
            'email' => 'jane@example.com',
            'google_id' => '0987654321'
        ]);
    }

    /**
     * Test validation fails without required fields
     */
    public function test_google_login_validation_fails()
    {
        $response = $this->postJson('/api/google-login', [
            'name' => 'John Doe'
            // Missing email and google_id
        ]);

        $response->assertStatus(422);
    }

    /**
     * Test token can be used for authenticated requests
     */
    public function test_token_can_authenticate_requests()
    {
        $response = $this->postJson('/api/google-login', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'google_id' => '1234567890'
        ]);

        $token = $response->json('token');

        // Use token to access protected route
        $profileResponse = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/profile');

        $profileResponse->assertStatus(200)
            ->assertJson([
                'data' => [
                    'email' => 'john@example.com'
                ]
            ]);
    }
}
