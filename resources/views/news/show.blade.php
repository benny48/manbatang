{{-- resources/views/news/show.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>
        {{ $news->title }} - {{ $setting->school_short_name ?? $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}
    </title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">

    {{-- HEADER mirip landing --}}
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
                <a href="{{ route('home') }}#profil" class="hover:underline">Profil</a>
                <a href="{{ route('home') }}#berita" class="hover:underline font-semibold underline">Berita</a>
                <a href="{{ route('gallery.public') }}" class="hover:underline">Galeri</a>
                <a href="{{ route('home') }}#ppdb" class="hover:underline">Info PPDB</a>
            </nav>
        </div>
    </header>

    <main class="py-10">
        <div class="max-w-6xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- KONTEN BERITA --}}
            <article class="lg:col-span-2">
                <p class="text-xs font-semibold tracking-widest text-emerald-600 uppercase mb-2">
                    Berita Madrasah
                </p>

                <h1 class="text-3xl font-bold mb-2">
                    {{ $news->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 mb-6">
                    @if ($news->published_at)
                        <span>
                            {{ $news->published_at->format('d M Y, H:i') }} WIB
                        </span>
                    @endif

                    @if ($news->author && $news->author->name)
                        <span>•</span>
                        <span>Oleh {{ $news->author->name }}</span>
                    @endif
                </div>

                @if ($news->cover_image_path)
                    <div class="mb-6">
                        <img src="{{ asset('storage/'.$news->cover_image_path) }}"
                             alt="{{ $news->title }}"
                             class="w-full rounded-xl border border-slate-200 object-cover max-h-[420px]">
                    </div>
                @endif

                @if ($news->excerpt)
                    <p class="mb-4 text-base font-medium text-slate-700">
                        {{ $news->excerpt }}
                    </p>
                @endif

                <div class="article-body mt-4 text-[15px] leading-relaxed">
                    {!! $news->body !!}
                </div>


            </article>

            {{-- SIDEBAR: BERITA LAINNYA --}}
            <aside class="lg:col-span-1">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4">
                    <h2 class="text-sm font-semibold text-slate-800 mb-3">
                        Berita lainnya
                    </h2>

                    @if ($otherNews->isEmpty())
                        <p class="text-xs text-slate-500">
                            Belum ada berita lain.
                        </p>
                    @else
                        <ul class="space-y-3 text-sm">
                            @foreach ($otherNews as $item)
                                <li class="border-b last:border-0 border-slate-100 pb-3 last:pb-0">
                                    <a href="{{ route('news.show', $item->slug) }}"
                                       class="block hover:text-emerald-700">
                                        <div class="font-medium line-clamp-2">
                                            {{ $item->title }}
                                        </div>
                                        <div class="mt-1 text-[11px] text-slate-500">
                                            @if ($item->published_at)
                                                {{ $item->published_at->format('d M Y') }}
                                            @endif
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="mt-4">
                    <a href="{{ route('home') }}#berita"
                       class="inline-flex items-center text-xs text-emerald-700 hover:underline">
                        ← Kembali ke daftar berita
                    </a>
                </div>
            </aside>
        </div>
    </main>

    <footer class="mt-10 border-t border-slate-200 py-4 text-center text-xs text-slate-500">
        &copy; {{ now()->year }}
        {{ $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}.
        All rights reserved.
    </footer>
</body>
</html>
