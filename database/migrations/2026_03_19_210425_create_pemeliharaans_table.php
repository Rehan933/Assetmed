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
        Schema::create('pemeliharaans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_aset')->constrained('asets')->onDelete('cascade');
            $table->date('tanggal_pemeliharaan');
            $table->enum('jenis_pemeliharaan', ['preventif', 'correctif'])->default('preventif');
            $table->string('deskripsi')->nullable();
            $table->bigInteger('biaya_pemeliharaan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeliharaans');
    }
};
