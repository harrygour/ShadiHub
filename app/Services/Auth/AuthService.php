<?php

namespace App\Services\Auth;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthService
{
    /**
     * Register User
     */
    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {

            $role = Role::where('slug', $data['role'])->firstOrFail();

            $user = User::create([
                'role_id'  => $role->id,
                'name'     => $data['name'],
                'mobile'   => $data['mobile'],
                'email'    => $data['email'] ?? null,
                'password' => $data['password'],
                'status'   => $data['role'] === 'customer',
            ]);

            Auth::login($user);

            return $user;
        });
    }

    /**
     * Login User (Email or Mobile)
     */
    public function login(array $credentials): bool
    {
        $login = $credentials['login'];

        $field = filter_var($login, FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile';

        $remember = $credentials['remember'] ?? false;

        if (Auth::attempt([
            $field => $login,
            'password' => $credentials['password'],
            'status' => true,
        ], $remember)) {

            $user = Auth::user();

            $user->update([
                'last_login_at' => now(),
                'last_login_ip' => request()->ip(),
            ]);

            return true;
        }

        return false;
    }

    /**
     * Logout
     */
    public function logout(): void
    {
        Auth::logout();

        request()->session()->invalidate();

        request()->session()->regenerateToken();
    }

    /**
     * Dashboard Redirect
     */
    public function redirectTo(User $user): string
    {
        return match ($user->role->slug) {

            'super-admin' => route('super.dashboard'),

            'admin' => route('admin.dashboard'),

            'vendor' => route('vendor.dashboard'),

            'vendor-staff' => route('vendor.dashboard'),

            default => route('customer.dashboard'),

        };
    }
}