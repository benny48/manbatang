<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->string('school_short_name')->nullable();
            $table->text('address')->nullable();
            $table->text('vision')->nullable();
            $table->text('mission')->nullable();
            $table->text('schedule_info')->nullable();   // jadwal belajar, jam layanan, dll.
            $table->text('ppdb_info')->nullable();
            $table->string('ppdb_whatsapp')->nullable();
            $table->string('ppdb_form_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};