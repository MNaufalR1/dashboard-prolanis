<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('claims', function (Blueprint $table) {

            $table->id();

            $table->foreignId('import_id')
                  ->constrained('imports')
                  ->onDelete('cascade');

            $table->string('fktp');
            $table->string('nama_desa');

            $table->integer('jumlah_lapangan');
            $table->integer('jumlah_terklaim');
            $table->integer('gagal_klaim');

            $table->decimal('harga',15,2);
            $table->decimal('fee_terbayar',15,2);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('claims');
    }
};