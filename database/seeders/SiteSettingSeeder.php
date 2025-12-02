<?php


namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        SiteSetting::firstOrCreate([], [
            'school_name'      => 'Madrasah Aliyah Negeri Batang',
            'school_short_name'=> 'MAN Batang',
            'address'          => 'Madrasah Aliyah Negeri, Jl. Jend Sutoyo No.1, Banyongsari, Karangasem Sel., Kec. Batang, Kabupaten Batang, Jawa Tengah 51216',
            'vision'           => 'Terwujudnya peserta didik Madrasah Aliyah Negeri Batang yang beriman, berakhlak mulia, berilmu, dan berwawasan global.',
            'mission'          => "- Menyelenggarakan pendidikan yang berlandaskan nilai-nilai Islami.\n- Mengembangkan potensi peserta didik secara optimal.\n- Meningkatkan penguasaan IPTEK dan literasi Al-Qur\'an.",
            'schedule_info'    => "Senin–Jumat: 07.00–15.00 WIB\nSabtu: Kegiatan Ekstrakurikuler",
            'ppdb_info'        => "PPDB MAN Batang dibuka setiap awal semester genap. Informasi resmi melalui website dan media sosial madrasah.",
            'ppdb_whatsapp'    => '6281234567890',
            'ppdb_form_url'    => 'https://example.com/ppdb-man-batang',
        ]);
    }
}
