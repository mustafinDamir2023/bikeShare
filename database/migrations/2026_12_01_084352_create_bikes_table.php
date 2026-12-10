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
        Schema::create('bikes', function (Blueprint $table) {
            $table->id();
            $table->string('serial', 40)->unique();
            $table->enum('kind', ['city', 'mountain', 'electric', 'cargo']);
            $table->foreignId('station_id')->nullable()->nullOnDelete(); // ON DELETE SET NULL
            $table->foreignId('ride_id')->nullable(); // FK добавим в следующей миграции!
            $table->enum('status', ['available', 'in_ride', 'maintenance', 'retired'])->default('available');
            $table->unsignedTinyInteger('battery_pct')->nullable();
            $table->decimal('mileage_km', 8, 1)->default(0);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bikes');
    }
};
