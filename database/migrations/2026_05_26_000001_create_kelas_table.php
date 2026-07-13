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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
             $table->string('nama_kelas');        // contoh: X IPA 1
            $table->string('tingkat', 10);       // X, XI, XII
            $table->string('jurusan', 50)->nullable(); // IPA, IPS, Bahasa
            // $table->foreignId('wali_kelas_id')->nullable()->constrained('guru')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
