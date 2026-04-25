<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): JsonResponse|RedirectResponse
    {
        $user = $this->authService->register($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Registered successfully.',
                'user'    => $user,
            ], 201);
        }

        return redirect()->route('todos.index')->with('status', 'Welcome, '.$user->name.'!');
    }

    public function login(LoginRequest $request): JsonResponse|RedirectResponse
    {
        $user = $this->authService->login($request->credentials(), $request);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Logged in successfully.',
                'user'    => $user,
            ]);
        }

        return redirect()->intended(route('todos.index'));
    }

    public function logout(Request $request): JsonResponse|RedirectResponse
    {
        $this->authService->logout($request);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logged out successfully.']);
        }

        return redirect()->route('login')->with('status', 'Logged out.');
    }
}
