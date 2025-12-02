<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>Dewan Guru - {{ $setting->school_short_name ?? 'MAN Batang' }}</title>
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
                    Dewan Guru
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
        <h1 class="text-2xl font-semibold mb-1">Dewan Guru</h1>
        <p class="text-sm text-slate-600 mb-6">
            Daftar dewan guru Madrasah Aliyah Negeri Batang.
        </p>

        @if($teachers->isEmpty())
            <p class="text-sm text-slate-500">Belum ada data guru.</p>
        @else
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="py-2 px-3 text-left font-medium text-slate-600">Nama</th>
                            <th class="py-2 px-3 text-left font-medium text-slate-600">NIP</th>
                            <th class="py-2 px-3 text-left font-medium text-slate-600">Mata Pelajaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                            <tr class="border-b border-slate-100">
                                <td class="py-2 px-3 text-slate-800">
                                    {{ $teacher->name }}
                                </td>
                                <td class="py-2 px-3 text-slate-600 text-xs">
                                    {{ $teacher->nip ?: '-' }}
                                </td>
                                <td class="py-2 px-3 text-slate-700 text-xs">
                                    {{ $teacher->subject }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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
