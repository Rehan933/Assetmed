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
        Schema::create('permintaan_perbaikans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_aset')->constrained('asets')->onDelete('cascade');
            $table->date('tanggal_perbaikan');
            $table->string('status_perbaikan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_perbaikans');
    }
};
