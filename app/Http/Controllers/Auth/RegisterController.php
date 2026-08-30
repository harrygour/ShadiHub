<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Register Page
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Register User
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = $this->authService->register(
            $request->validated()
        );

        return redirect(
            $this->authService->redirectTo($user)
        )->with(
            'success',
            'Registration completed successfully.'
        );
    }
}