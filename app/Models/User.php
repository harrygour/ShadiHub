<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [

        'role_id',

        'name',

        'mobile',

        'email',

        'password',

        'profile_photo',

        'status'

    ];

    protected $hidden = [

        'password',

        'remember_token'

    ];

    protected function casts(): array
    {
        return [

            'email_verified_at' => 'datetime',

            'mobile_verified_at' => 'datetime',

            'last_login_at' => 'datetime',

            'status' => 'boolean',

            'password' => 'hashed',

        ];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }
}