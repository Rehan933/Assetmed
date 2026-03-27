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
        Schema::create('asets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_kategori')->constrained('kategoris')->onDelete('cascade');
            $table->foreignId('id_lokasi')->constrained('lokasis')->onDelete('cascade');
            $table->foreignId('id_penanggung_jawab')->constrained('penanggung_jawabs')->onDelete('cascade');
            $table->string('nama_aset');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('nilai_aset');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asets');
    }
};
