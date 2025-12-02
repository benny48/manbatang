<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // kalau sebelumnya user_id pakai foreignId()->constrained()
            // kita drop foreign key-nya dulu, baru drop kolom
            try {
                $table->dropForeign(['user_id']);
            } catch (\Throwable $e) {
                // kalau fk-nya tidak ada, abaikan saja
            }

            $table->dropColumn('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            // kalau mau di-rollback, kita bikin lagi (nullable saja biar aman)
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        });
    }
};
