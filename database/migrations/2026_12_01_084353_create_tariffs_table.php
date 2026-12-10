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
        Schema::create('tariffs', function (Blueprint $table) {
            $table->id();
            $table->enum('bike_kind', ['city', 'mountain', 'electric', 'cargo']);
            $table->decimal('unlock_fee', 8, 2)->default(0);
            $table->decimal('per_minute', 6, 2);
            $table->unsignedSmallInteger('free_minutes')->default(0);
            $table->boolean('is_active')->default(true); // TINYINT(1) в Laravel

            $table->unique(['bike_kind', 'is_active']); // UNIQUE KEY uq_kind
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tariffs');
    }
};
