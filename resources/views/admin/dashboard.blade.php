{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    @php
        $newsCount    = \App\Models\News::count();
        $galleryCount = \App\Models\Gallery::count();
        $leaderCount  = \App\Models\Leader::count();
        $teacherCount = \App\Models\Teacher::count();
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400">
                    {{ auth()->user()->is_admin ? 'Administrator' : 'Kontributor' }} Panel
                </p>
                <h2 class="mt-1 font-semibold text-xl text-gray-800 leading-tight flex items-center gap-2">
                    Halo, {{ auth()->user()->name }}
                    <!-- <span class="text-lg">👋</span> -->
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Kelola konten landing page Madrasah Aliyah Negeri Batang dari satu tempat.
                </p>
            </div>

            <div class="hidden sm:flex items-center gap-3">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-medium
                             bg-emerald-50 text-emerald-700 border border-emerald-100">
                    <!-- <span class="text-base">🎓</span> -->
                    <span>
                        {{ auth()->user()->is_admin ? 'Admin MAN Batang' : 'Kontributor MAN Batang' }}
                    </span>
                </span>

                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-medium
                          border border-slate-200 text-slate-600 hover:bg-slate-50">
                    Lihat halaman publik
                    <span class="text-[13px]">↗</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Top stats --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
                    <!-- <div class="w-9 h-9 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-600">
                        📰
                    </div> -->
                    <div>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Berita</p>
                        <p class="text-lg font-semibold text-slate-800">{{ $newsCount }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
                    <!-- <div class="w-9 h-9 rounded-full bg-sky-50 flex items-center justify-center text-sky-600">
                        📷
                    </div> -->
                    <div>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Foto Galeri</p>
                        <p class="text-lg font-semibold text-slate-800">{{ $galleryCount }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
                    <!-- <div class="w-9 h-9 rounded-full bg-amber-50 flex items-center justify-center text-amber-600">
                        🧑‍💼
                    </div> -->
                    <div>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Pimpinan</p>
                        <p class="text-lg font-semibold text-slate-800">{{ $leaderCount }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 flex items-center gap-3">
                    <!-- <div class="w-9 h-9 rounded-full bg-fuchsia-50 flex items-center justify-center text-fuchsia-600">
                        📚
                    </div> -->
                    <div>
                        <p class="text-[11px] uppercase tracking-wide text-slate-400">Dewan Guru</p>
                        <p class="text-lg font-semibold text-slate-800">{{ $teacherCount }}</p>
                    </div>
                </div>
            </div>

            {{-- Hero / quick help --}}
            <div class="grid md:grid-cols-3 gap-4">
                {{-- hero card --}}
                <div class="md:col-span-2">
                    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-600 to-sky-500 text-white shadow-md">
                        <div class="absolute -right-10 -bottom-12 w-48 h-48 bg-white/10 rounded-full blur-3xl"></div>
                        <div class="p-6 sm:p-7 relative z-10">
                            <p class="text-xs uppercase tracking-wide text-emerald-100 mb-1">
                                Dashboard MAN Batang
                            </p>
                            <h1 class="text-2xl sm:text-3xl font-semibold mb-2">
                                Apa yang ingin Anda kerjakan hari ini?
                            </h1>
                            <p class="text-sm sm:text-base text-emerald-50 max-w-xl">
                                {{ auth()->user()->is_admin
                                    ? 'Tambah berita terbaru, update galeri kegiatan, atur informasi PPDB, dan kelola akun pengguna dari satu panel.'
                                    : 'Fokus menulis berita dan mengunggah dokumentasi kegiatan madrasah dengan alur yang sederhana.' }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-3 text-xs sm:text-sm">
                                <a href="{{ route('admin.news.create') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white text-emerald-700 font-medium shadow-sm hover:bg-emerald-50">
                                    Tulis berita baru
                                </a>
                                <a href="{{ route('admin.gallery.create') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-emerald-100 text-emerald-50 hover:bg-white/10">
                                    Tambah foto galeri
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- small tips / info --}}
                <div class="space-y-3">
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4 text-xs text-slate-600">
                        <div class="flex items-center gap-2 mb-2">
                            <!-- <span class="text-base">💡</span> -->
                            <p class="font-semibold text-slate-800 text-sm">Tips singkat</p>
                        </div>
                        <ul class="space-y-1">
                            <li>• Berita yang <span class="font-medium">belum dipublish</span> tidak akan muncul di landing.</li>
                            <li>• Di galeri, aktifkan opsi <span class="font-medium">“Tampilkan”</span> untuk foto yang sudah siap.</li>
                            @if(auth()->user()->is_admin)
                                <li>• Atur struktur pimpinan & dewan guru di menu <span class="font-medium">Pimpinan</span> dan <span class="font-medium">Dewan Guru</span>.</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Quick actions grid --}}
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-slate-800">Menu cepat</h3>
                    <span class="text-[11px] text-slate-400">
                        Pilih menu sesuai pekerjaan yang paling sering Anda lakukan.
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    {{-- Berita --}}
                    <a href="{{ route('admin.news.index') }}"
                       class="group rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 transition
                              p-4 flex flex-col justify-between shadow-sm">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <div class="inline-flex items-center gap-2 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-full px-2 py-0.5 mb-1">
                                    <!-- <span class="text-base">📰</span> -->
                                    <span>Konten utama</span>
                                </div>
                                <div class="text-sm font-semibold text-slate-800">
                                    Manajemen Berita
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 mb-3">
                            Tambah dan kelola berita yang akan tampil di landing page MAN Batang.
                        </p>
                        <span class="mt-auto inline-flex items-center text-xs font-medium text-emerald-700 group-hover:underline">
                            Kelola berita
                            <span class="ml-1">→</span>
                        </span>
                    </a>

                    {{-- Galeri --}}
                    <a href="{{ route('admin.gallery.index') }}"
                       class="group rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 transition
                              p-4 flex flex-col justify-between shadow-sm">
                        <div class="flex items-start justify-between mb-3">
                            <div>
                                <div class="inline-flex items-center gap-2 text-xs font-medium text-sky-700 bg-sky-50 border border-sky-100 rounded-full px-2 py-0.5 mb-1">
                                    <span class="text-base">📷</span>
                                    <span>Dokumentasi</span>
                                </div>
                                <div class="text-sm font-semibold text-slate-800">
                                    Manajemen Galeri
                                </div>
                            </div>
                        </div>
                        <p class="text-xs text-slate-500 mb-3">
                            Kelola foto-foto kegiatan dan dokumentasi yang tampil di galeri publik.
                        </p>
                        <span class="mt-auto inline-flex items-center text-xs font-medium text-sky-700 group-hover:underline">
                            Kelola galeri
                            <span class="ml-1">→</span>
                        </span>
                    </a>

                    {{-- Kartu berikut hanya untuk ADMIN --}}
                    @if (auth()->user()->is_admin)
                        {{-- Pengaturan Madrasah --}}
                        <a href="{{ route('admin.settings.edit') }}"
                           class="group rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 transition
                                  p-4 flex flex-col justify-between shadow-sm">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <div class="inline-flex items-center gap-2 text-xs font-medium text-amber-700 bg-amber-50 border border-amber-100 rounded-full px-2 py-0.5 mb-1">
                                        <!-- <span class="text-base">🏫</span> -->
                                        <span>Profil madrasah</span>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-800">
                                        Pengaturan Madrasah
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mb-3">
                                Ubah nama sekolah, alamat, visi–misi, jadwal, dan informasi PPDB yang tampil di landing.
                            </p>
                            <span class="mt-auto inline-flex items-center text-xs font-medium text-amber-700 group-hover:underline">
                                Buka pengaturan
                                <span class="ml-1">→</span>
                            </span>
                        </a>

                        {{-- Manajemen User --}}
                        <a href="{{ route('admin.users.index') }}"
                           class="group rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 transition
                                  p-4 flex flex-col justify-between shadow-sm">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <div class="inline-flex items-center gap-2 text-xs font-medium text-fuchsia-700 bg-fuchsia-50 border border-fuchsia-100 rounded-full px-2 py-0.5 mb-1">
                                        <!-- <span class="text-base">👤</span> -->
                                        <span>Akses admin</span>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-800">
                                        Manajemen User
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mb-3">
                                Tambah, edit, dan hapus akun yang memiliki akses ke panel admin MAN Batang.
                            </p>
                            <span class="mt-auto inline-flex items-center text-xs font-medium text-fuchsia-700 group-hover:underline">
                                Kelola user
                                <span class="ml-1">→</span>
                            </span>
                        </a>

                        {{-- Manajemen Pimpinan Madrasah --}}
                        <a href="{{ route('admin.leaders.index') }}"
                           class="group rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 transition
                                  p-4 flex flex-col justify-between shadow-sm">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <div class="inline-flex items-center gap-2 text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-full px-2 py-0.5 mb-1">
                                        <!-- <span class="text-base">👨‍🏫</span> -->
                                        <span>Pimpinan</span>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-800">
                                        Pimpinan Madrasah
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mb-3">
                                Kelola data kepala madrasah dan jajaran pimpinan yang tampil di halaman publik.
                            </p>
                            <span class="mt-auto inline-flex items-center text-xs font-medium text-emerald-700 group-hover:underline">
                                Kelola pimpinan
                                <span class="ml-1">→</span>
                            </span>
                        </a>

                        {{-- Manajemen Dewan Guru --}}
                        <a href="{{ route('admin.teachers.index') }}"
                           class="group rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 transition
                                  p-4 flex flex-col justify-between shadow-sm">
                            <div class="flex items-start justify-between mb-3">
                                <div>
                                    <div class="inline-flex items-center gap-2 text-xs font-medium text-sky-700 bg-sky-50 border border-sky-100 rounded-full px-2 py-0.5 mb-1">
                                        <!-- <span class="text-base">📚</span> -->
                                        <span>Dewan guru</span>
                                    </div>
                                    <div class="text-sm font-semibold text-slate-800">
                                        Dewan Guru
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 mb-3">
                                Kelola daftar guru, NIP, dan mata pelajaran yang tampil di halaman Dewan Guru.
                            </p>
                            <span class="mt-auto inline-flex items-center text-xs font-medium text-sky-700 group-hover:underline">
                                Kelola guru
                                <span class="ml-1">→</span>
                            </span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
