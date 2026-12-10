<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email', 190)->unique();
            $table->string('phone', 20)->nullable()->unique();
            $table->string('password_hash', 255);
            $table->string('first_name', 60)->nullable();
            $table->string('last_name', 60)->nullable();
            $table->foreignId('role_id')->constrained('roles'); // ON DELETE RESTRICT (по умолчанию)
            $table->enum('status', ['pending', 'active', 'blocked'])->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate(); // ON UPDATE CURRENT_TIMESTAMP
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
