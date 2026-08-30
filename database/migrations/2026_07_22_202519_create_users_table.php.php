<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {

            $table->id();

            $table->foreignId('role_id')
                ->constrained('roles')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('name');

            $table->string('mobile',20)->unique();

            $table->string('email')->nullable()->unique();

            $table->string('password');

            $table->string('profile_photo')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamp('email_verified_at')->nullable();

            $table->timestamp('mobile_verified_at')->nullable();

            $table->timestamp('last_login_at')->nullable();

            $table->string('last_login_ip')->nullable();

            $table->rememberToken();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};