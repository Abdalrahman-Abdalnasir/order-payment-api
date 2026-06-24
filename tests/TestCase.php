<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function authenticate(User $user): string
    {
        $token = JWTAuth::fromUser($user);

        $this->withHeader('Authorization', 'Bearer '.$token);

        return $token;
    }

    protected function actingAsApiUser(?User $user = null): User
    {
        $user ??= User::factory()->create();
        $this->authenticate($user);

        return $user;
    }
}
