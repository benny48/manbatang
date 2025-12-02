{{-- resources/views/gallery/public-index.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Galeri Foto - {{ $setting->school_short_name ?? $setting->school_name ?? 'Madrasah' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">
    {{-- NAVBAR SEDERHANA --}}
    <header class="bg-emerald-700 text-white">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <a href="{{ route('home') }}" class="block">
                    <div class="text-lg font-semibold">
                        {{ $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}
                    </div>
                    <div class="text-xs text-emerald-100">
                        {{ $setting->school_short_name ?? 'MAN Batang' }}
                    </div>
                </a>
            </div>

            <nav class="hidden md:flex gap-4 text-sm">
                <a href="{{ route('home') }}#profil" class="hover:underline">
                    Profil
                </a>
                <a href="{{ route('home') }}#berita" class="hover:underline">
                    Berita
                </a>
                <a href="{{ route('gallery.public') }}"
                class="hover:underline font-semibold underline">
                    Galeri
                </a>
                <a href="{{ route('home') }}#ppdb" class="hover:underline">
                    Info PPDB
                </a>
            </nav>
        </div>
    </header>


    <main class="py-10">
        <div class="max-w-6xl mx-auto px-4 space-y-6">
            {{-- JUDUL HALAMAN --}}
            <div class="text-center space-y-2">
                <p class="text-xs font-semibold tracking-widest text-emerald-600 uppercase">
                    Dokumentasi Kegiatan
                </p>
                <h1 class="text-3xl font-bold">
                    Galeri Foto {{ $setting->school_short_name ?? 'MAN Batang' }}
                </h1>
                <p class="text-sm text-slate-600 max-w-2xl mx-auto">
                    Kumpulan dokumentasi kegiatan pembelajaran, lomba, ekstrakurikuler, dan aktivitas lain
                    di lingkungan {{ $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}.
                </p>
            </div>

            {{-- LIST GALERI --}}
            @if ($items->isEmpty())
                <div class="mt-10 text-center text-sm text-slate-500">
                    Belum ada foto galeri yang ditampilkan.
                </div>
            @else
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                    @foreach ($items as $item)
                        <article class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                            @if ($item->image_path)
                                <a href="{{ asset('storage/'.$item->image_path) }}" target="_blank" class="block">
                                    <img src="{{ asset('storage/'.$item->image_path) }}"
                                         alt="{{ $item->title }}"
                                         class="w-full h-40 object-cover">
                                </a>
                            @endif

                            <div class="p-3 flex-1 flex flex-col">
                                <h2 class="text-sm font-semibold line-clamp-2">
                                    {{ $item->title }}
                                </h2>
                                @if ($item->description)
                                    <p class="mt-1 text-xs text-slate-500 line-clamp-2">
                                        {{ $item->description }}
                                    </p>
                                @endif

                                <div class="mt-2 text-[11px] text-slate-500">
                                    @if ($item->taken_at)
                                        Diambil: {{ $item->taken_at->format('d M Y') }}
                                    @else
                                        Diunggah: {{ $item->created_at->format('d M Y') }}
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- PAGINATION --}}
                <div class="mt-8">
                    {{ $items->links() }}
                </div>
            @endif
        </div>
    </main>

    <footer class="mt-10 border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        &copy; {{ now()->year }}
        {{ $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}.
        All rights reserved.
    </footer>
</body>
</html>
