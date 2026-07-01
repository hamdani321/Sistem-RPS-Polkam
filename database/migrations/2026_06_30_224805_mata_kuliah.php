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
        Schema::create('mata_kuliah', function (Blueprint $table) {
            $table->id();
            $table->integer('prodi_id');
            $table->integer('dosen_id');
            $table->string('nama');
            $table->string('kode');
            $table->integer('sks_teori');
            $table->integer('sks_praktek');
            $table->string('sifat');
            $table->integer('semester_id');
            $table->enum('semester', ["Ganjil", "Genap"]);
            $table->timeStamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::dropIfExists('mata_kuliah');
    }
};
