<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Login Page
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Login
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (! $this->authService->login(
            $request->validated()
        )) {

            return back()
                ->withInput()
                ->withErrors([
                    'login' => 'Invalid credentials.'
                ]);
        }

        return redirect(
            $this->authService->redirectTo(auth()->user())
        );
    }

    /**
     * Logout
     */
    public function destroy(): RedirectResponse
    {
        $this->authService->logout();

        return redirect()
            ->route('login')
            ->with(
                'success',
                'Logged out successfully.'
            );
    }
}