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
    Schema::create('settings', function (Blueprint $table) {
        $table->id();
        $table->string('app_name')->default('Stockify');
        $table->string('app_logo')->nullable();
        $table->timestamps();
    });

    // Otomatis buat 1 baris default saat migrasi
    \DB::table('settings')->insert([
        'app_name' => 'Stockify',
        'app_logo' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

public function down(): void
{
    Schema::dropIfExists('settings');
}
};
