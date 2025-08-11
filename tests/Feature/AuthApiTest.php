<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_login_success()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'access_token',
            'token_type',
        ]);
    }

    public function test_auth_login_with_wrong_password()
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Invalid credentials',
        ]);
    }

    public function test_auth_login_with_wrong_email()
    {
        User::factory()->create();

        $response = $this->postJson('/api/login', [
            'email' => 'asal@email.com',
            'password' => 'password',
        ]);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => 'Invalid credentials',
        ]);
    }

    public function test_auth_login_with_invalid_email()
    {
        $response = $this->postJson('/api/login', [
            'email' => 'email invalid',
            'password' => 'password',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'The email field must be a valid email address.',
            'errors' => [
                'email' => [
                    'The email field must be a valid email address.'
                ]
            ]
        ]);
    }

    public function test_auth_login_with_empty_email()
    {
        $response = $this->postJson('/api/login', [
            'email' => '',
            'password' => 'password',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'The email field is required.',
            'errors' => [
                'email' => [
                    'The email field is required.'
                ]
            ]
        ]);
    }

    public function test_auth_login_with_empty_password()
    {
        $user = User::factory()->create();
        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'The password field is required.',
            'errors' => [
                'password' => [
                    'The password field is required.'
                ]
            ]
        ]);
    }

    public function test_auth_login_with_empty_email_and_password()
    {
        $response = $this->postJson('/api/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'The email field is required. (and 1 more error)',
            'errors' => [
                'email' => [
                    'The email field is required.'
                ],
                'password' => [
                    'The password field is required.'
                ]
            ]
        ]);
    }

    public function test_auth_register_success()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'lX7Yt',
            'email' => 'lX7Yt@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'access_token',
            'token_type',
        ]);
    }

    public function test_auth_register_with_empty_name()
    {
        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'lX7Yt@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'The name field is required.',
            'errors' => [
                'name' => [
                    'The name field is required.'
                ]
            ]
        ]);
    }

    public function test_auth_register_with_empty_confirm_password()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'test',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(422);
        $response->assertJson([
            'message' => 'The password field confirmation does not match.',
            'errors' => [
                'password' => [
                    'The password field confirmation does not match.'
                ]
            ]
        ]);
    }
}
