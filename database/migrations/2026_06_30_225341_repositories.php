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
        Schema::create('repositories', function (Blueprint $table) {
            $table->id();
            $table->integer('mata_kuliah_id');
            $table->integer('prodi_id');
            $table->string('path');
            $table->enum('kategori', ["rps", 'sap', 'modul', 'uts', 'kontrak_kuliah']);
            $table->enum('status', ["Approve", "Reject", "Review"]);
            $table->text('message');
            $table->timeStamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::dropIfExists('repositories');
    }
};
