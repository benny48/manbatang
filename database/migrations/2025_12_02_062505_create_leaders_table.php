<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leaders', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // nama pimpinan
            $table->string('position');             // jabatan
            $table->string('photo_path')->nullable(); // path foto di storage
            $table->unsignedInteger('sort_order')->default(0); // urutan tampilan
            $table->boolean('is_active')->default(true);       // kalau mau hide/nonaktifkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leaders');
    }
};
