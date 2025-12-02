<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>Pimpinan Madrasah - {{ $setting->school_short_name ?? 'MAN Batang' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900">
<header class="fixed top-0 inset-x-0 z-40 bg-emerald-700/95 text-white backdrop-blur">
    <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
        <div class="flex items-center gap-3">
            @if (!empty($setting->school_icon_path))
                <img src="{{ asset('storage/'.$setting->school_icon_path) }}"
                     class="w-10 h-10 rounded-full border border-emerald-300/60 bg-white object-cover">
            @else
                <div class="w-10 h-10 rounded-full bg-emerald-500/40 border border-emerald-300/60 flex items-center justify-center text-xs font-semibold">
                    {{ $setting->school_short_name ?? 'MAN' }}
                </div>
            @endif
            <div>
                <div class="text-sm font-semibold md:text-lg">
                    {{ $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}
                </div>
                <div class="text-[11px] text-emerald-100 md:text-xs">
                    Pimpinan Madrasah
                </div>
            </div>
        </div>

        <a href="{{ route('home') }}"
           class="hidden md:inline-flex text-xs border border-emerald-200 rounded-full px-3 py-1 hover:bg-emerald-600">
            ← Kembali ke beranda
        </a>
    </div>
</header>

<main class="pt-20 min-h-screen">
    <section class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-semibold mb-1">Pimpinan Madrasah</h1>
        <p class="text-sm text-slate-600 mb-6">
            Daftar pimpinan Madrasah Aliyah Negeri Batang.
        </p>

        @if($leaders->isEmpty())
            <p class="text-sm text-slate-500">Belum ada data pimpinan.</p>
        @else
            <div class="grid md:grid-cols-3 gap-6">
                @foreach($leaders as $leader)
                    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 flex flex-col items-center text-center">
                        @if($leader->photo_path)
                            <img src="{{ asset('storage/'.$leader->photo_path) }}"
                                 class="w-24 h-32 object-cover rounded-md border border-slate-200 mb-3" />
                        @else
                            <div class="w-24 h-32 rounded-md bg-slate-100 flex items-center justify-center text-sm text-slate-500 mb-3">
                                {{ $leader->name }}
                            </div>
                        @endif
                        <div class="text-sm font-semibold text-slate-800">{{ $leader->name }}</div>
                        <div class="text-xs text-slate-600 mt-0.5">{{ $leader->position }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</main>

<footer class="bg-slate-900 text-slate-400 text-xs">
    <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between">
        <div>© {{ now()->year }} {{ $setting->school_short_name ?? 'MAN Batang' }}</div>
        <div>Landing page by GIS (Benny Arfan)</div>
    </div>
</footer>
</body>
</html>
