<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AuthService
{
    private readonly StatefulGuard $guard;

    public function __construct(AuthFactory $auth)
    {
        /** @var StatefulGuard $guard */
        $guard = $auth->guard('web');
        $this->guard = $guard;
    }

    /**
     * @param  array{name: string, email: string, password: string}  $data
     */
    public function register(array $data): User
    {
        $user = User::create($data);

        $this->guard->login($user);

        return $user;
    }

    /**
     * @param  array{email: string, password: string}  $credentials
     */
    public function login(array $credentials, Request $request): User
    {
        if (! $this->guard->attempt($credentials, remember: true)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        /** @var User $user */
        $user = $this->guard->user();

        return $user;
    }

    public function logout(Request $request): void
    {
        $this->guard->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
