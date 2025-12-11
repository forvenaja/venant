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
        Schema::create('queues', function (Blueprint $table) {
    $table->id();
    $table->string('nomor_antrian')->unique(); // contoh: A001, A002 dst
    $table->string('nama');
    $table->string('keperluan');
    $table->enum('status', ['menunggu', 'dipanggil', 'selesai'])->default('menunggu');
    $table->timestamp('waktu_daftar')->useCurrent();
    $table->timestamp('waktu_dipanggil')->nullable();
    $table->timestamps();
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
