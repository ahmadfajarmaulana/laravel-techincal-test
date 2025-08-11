<?php

namespace Tests\Unit;

use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;
use Illuminate\Support\Facades\Validator;

class AuthValidationTest extends TestCase
{
    #[Test]
    public function user_password_is_required()
    {
        $data = ['email' => 'user@gmail.com'];

        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('password', $validator->errors()->messages());
    }

    #[Test]
    public function user_email_must_be_valid()
    {
        $data = ['email' => 'coba', 'password' => 'password'];

        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        $validator = Validator::make($data, $rules);

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('email', $validator->errors()->messages());
    }

    #[Test]
    public function user_login_is_valid()
    {
        $data = ['email' => 'user@gmail.com', 'password' => 'password'];

        $rules = [
            'email' => 'required|email',
            'password' => 'required',
        ];

        $validator = Validator::make($data, $rules);

        $this->assertFalse($validator->fails());
        $this->assertTrue(true);
    }
}
