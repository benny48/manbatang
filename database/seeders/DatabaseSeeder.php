<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    // public function run(): void
    // {
    //     // User::factory(10)->create();

    //     User::factory()->create([
    //         'name' => 'Test User',
    //         'email' => 'test@example.com',
    //     ]);
    //     $this->call(SiteSettingSeeder::class);
    // }
        public function run(): void
    {
        // Admin default MAN Batang
        $adminEmail = 'admin@manbatang.sch.id';

        if (! User::where('email', $adminEmail)->exists()) {
            User::create([
                'name'     => 'Administrator',
                'email'    => $adminEmail,
                'password' => Hash::make('password123'), // ganti sendiri nanti
                'is_admin' => true,                       // pastikan kolom ini ada di tabel users
            ]);
        }

        // Kalau mau tambah seeder lain, panggil di sini:
        // $this->call([
        //     NewsSeeder::class,
        // ]);
    }
}
