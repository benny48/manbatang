<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <title>{{ $setting->school_short_name ?? 'MAN Batang' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900">
    {{-- HEADER STICKY --}}
    <header class="fixed top-0 inset-x-0 z-40 bg-emerald-700/95 text-white backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                @if (!empty($setting->school_icon_path))
                    <img src="{{ asset('storage/'.$setting->school_icon_path) }}"
                        alt="Icon {{ $setting->school_short_name ?? 'MAN Batang' }}"
                        class="w-10 h-10 rounded-full border border-emerald-300/60 bg-white object-cover">
                @else
                    {{-- fallback kalau belum ada icon --}}
                    <div class="w-10 h-10 rounded-full bg-emerald-500/40 border border-emerald-300/60 flex items-center justify-center text-xs font-semibold">
                        {{ $setting->school_short_name ?? 'MAN' }}
                    </div>
                @endif

                <div>
                    <div class="text-sm font-semibold md:text-lg">
                        {{ $setting->school_name ?? 'Madrasah Aliyah Negeri Batang' }}
                    </div>
                    <div class="text-[11px] text-emerald-100 md:text-xs">
                        {{ $setting->school_short_name ?? 'MAN Batang' }}
                    </div>
                </div>
            </div>

        <nav class="hidden md:flex gap-4 text-sm">
            {{-- Section di landing (pakai #, ikut scroll-spy) --}}
            <a href="#profil"
            data-section="profil"
            class="nav-link inline-flex items-center border-b-2 border-transparent hover:border-emerald-200 hover:text-emerald-100 pb-0.5">
                Profil
            </a>

            {{-- Halaman terpisah (pimpinan & dewan guru) --}}
            <a href="{{ route('leaders.public') }}"
            class="inline-flex items-center border-b-2 border-transparent hover:border-emerald-200 hover:text-emerald-100 pb-0.5">
                Pimpinan
            </a>
            <a href="{{ route('teachers.public') }}"
            class="inline-flex items-center border-b-2 border-transparent hover:border-emerald-200 hover:text-emerald-100 pb-0.5">
                Dewan Guru
            </a>

            <a href="#berita"
            data-section="berita"
            class="nav-link inline-flex items-center border-b-2 border-transparent hover:border-emerald-200 hover:text-emerald-100 pb-0.5">
                Berita
            </a>
            <a href="#galeri"
            data-section="galeri"
            class="nav-link inline-flex items-center border-b-2 border-transparent hover:border-emerald-200 hover:text-emerald-100 pb-0.5">
                Galeri
            </a>
            <a href="#ppdb"
            data-section="ppdb"
            class="nav-link inline-flex items-center border-b-2 border-transparent hover:border-emerald-200 hover:text-emerald-100 pb-0.5">
                Info PPDB
            </a>

        </nav>

        </div>
    </header>

    {{-- kasih padding top supaya konten tidak ketimpa header --}}
    <main class="min-h-screen pt-20">
        {{-- HERO --}}
        <section class="bg-gradient-to-br from-emerald-700 to-slate-900 text-white">
            <div class="max-w-6xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <p class="text-sm uppercase tracking-wide text-emerald-100 mb-2">
                        Madrasah Aliyah Negeri Batang
                    </p>
                    <h1 class="text-3xl md:text-4xl font-bold mb-3">
                        Mencetak Generasi Qur’ani dan Berprestasi
                    </h1>
                    <p class="text-sm md:text-base text-emerald-100 mb-5">
                        Pendidikan Islam terpadu dengan ilmu pengetahuan dan teknologi,
                        dalam lingkungan yang religius dan berkarakter.
                    </p>
                    <div class="flex flex-wrap gap-3">
                        <a href="#ppdb"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-amber-400 text-slate-900 text-sm font-semibold">
                            Info PPDB
                        </a>
                        <a href="#berita"
                           class="inline-flex items-center px-4 py-2 rounded-full border border-emerald-200 text-sm">
                            Lihat Berita Terbaru
                        </a>
                    </div>
                </div>
                <div class="bg-white/5 rounded-2xl p-4 border border-white/10 text-sm">
                    <div class="font-semibold mb-2">Alamat Madrasah</div>
                    <p class="text-emerald-100">
                        {{ $setting->address }}
                    </p>
                    <div class="mt-4">
                        <div class="text-xs uppercase tracking-wide text-emerald-200">Jadwal</div>
                        <pre class="mt-1 text-emerald-100 text-xs whitespace-pre-line">
{{ $setting->schedule_info }}</pre>
                    </div>
                </div>
            </div>
        </section>

        {{-- PROFIL / VISI MISI --}}
        <section id="profil" class="scroll-mt-24 max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-xl font-semibold mb-2">Visi</h2>
                <p class="text-sm text-slate-700 whitespace-pre-line">
                    {{ $setting->vision }}
                </p>
            </div>
            <div>
                <h2 class="text-xl font-semibold mb-2">Misi</h2>
                <ul class="text-sm text-slate-700 space-y-1">
                    @foreach (explode("\n", (string) $setting->mission) as $line)
                        @if (trim($line) !== '')
                            <li class="flex gap-2">
                                <span class="mt-1 w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                <span>{{ $line }}</span>
                            </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- BERITA TERBARU --}}
        <section id="berita" class="scroll-mt-24 bg-white border-y border-slate-200">
            <div class="max-w-6xl mx-auto px-4 py-10">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold">Berita Terbaru</h2>
                </div>

                @if ($latestNews->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada berita.</p>
                @else
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach ($latestNews as $item)
                            <article class="bg-slate-50 rounded-xl border border-slate-200 overflow-hidden">
                                @if ($item->cover_image_path)
                                    <img src="{{ asset('storage/'.$item->cover_image_path) }}"
                                         class="w-full h-40 object-cover" alt="">
                                @endif
                                <div class="p-3">
                                    <div class="text-[11px] text-slate-500 mb-1">
                                        {{ optional($item->published_at)->format('d M Y') }}
                                    </div>
                                    <h3 class="text-sm font-semibold line-clamp-2">
                                        <a href="{{ route('news.show', $item->slug) }}" class="hover:text-emerald-700">
                                            {{ $item->title }}
                                        </a>
                                    </h3>
                                    @if ($item->excerpt)
                                        <p class="mt-1 text-xs text-slate-600 line-clamp-3">
                                            {{ $item->excerpt }}
                                        </p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- GALERI --}}
        <section id="galeri" class="scroll-mt-24 max-w-6xl mx-auto px-4 py-10">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-semibold">Galeri Kegiatan</h2>
                <a href="{{ route('gallery.public') }}" class="text-sm text-emerald-700 hover:underline">
                    Lihat semua
                </a>
            </div>

            @if ($gallery->isEmpty())
                <p class="text-sm text-slate-500">Belum ada foto galeri.</p>
            @else
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach ($gallery as $g)
                        <div class="bg-white rounded-lg border border-slate-200 overflow-hidden">
                            <img src="{{ asset('storage/'.$g->image_path) }}"
                                 class="w-full h-32 object-cover" alt="">
                            <div class="p-2">
                                <p class="text-[11px] font-medium line-clamp-2">
                                    {{ $g->title }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- INFO PPDB --}}
        <section id="ppdb" class="scroll-mt-24 bg-emerald-700 text-white">
            <div class="max-w-6xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-xl font-semibold mb-2">Informasi PPDB</h2>
                    <p class="text-sm text-emerald-100 whitespace-pre-line mb-4">
                        {{ $setting->ppdb_info }}
                    </p>
                    <div class="space-y-1 text-sm">
                        @if($setting->ppdb_whatsapp)
                            <div>No. WA PPDB: <span class="font-semibold">{{ $setting->ppdb_whatsapp }}</span></div>
                        @endif
                    </div>
                </div>
                <div class="space-y-3">
                    @if($setting->ppdb_form_url)
                        <a href="{{ $setting->ppdb_form_url }}"
                           class="inline-flex items-center px-4 py-2 rounded-full bg-amber-400 text-slate-900 text-sm font-semibold">
                            Buka Form Pendaftaran Online
                        </a>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-900 text-slate-400 text-xs">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between">
            <div>© {{ now()->year }} {{ $setting->school_short_name ?? 'MAN Batang' }}</div>
            <div>Landing page by GIS (BA)</div>
        </div>
    </footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navLinks = document.querySelectorAll('.nav-link');
        const anchorLinks = document.querySelectorAll('a[href^="#"]');

        const sections = {
            profil: document.getElementById('profil'),
            berita: document.getElementById('berita'),
            galeri: document.getElementById('galeri'),
            ppdb: document.getElementById('ppdb'),
        };

        function setActive(sectionKey) {
            navLinks.forEach(link => {
                const key = link.getAttribute('data-section');
                if (key === sectionKey) {
                    link.classList.add('text-amber-300', 'border-amber-300');
                } else {
                    link.classList.remove('text-amber-300', 'border-amber-300');
                }
            });
        }

        function onScroll() {
            const scrollPos = window.scrollY || window.pageYOffset;
            const offset = 140;

            let current = null;

            Object.entries(sections).forEach(([key, el]) => {
                if (!el) return;
                const top = el.offsetTop - offset;
                if (scrollPos >= top) {
                    current = key;
                }
            });

            if (current) {
                setActive(current);
            }
        }

        // highlight nav saat scroll
        onScroll();
        window.addEventListener('scroll', onScroll);

        // smooth scroll untuk SEMUA link yang href-nya "#..."
        anchorLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                const href = this.getAttribute('href') || '';
                if (!href.startsWith('#')) return;

                const targetId = href.replace('#', '');
                const target = document.getElementById(targetId);
                if (!target) return;

                e.preventDefault();

                const headerOffset = 80;
                const elementPosition = target.getBoundingClientRect().top + window.pageYOffset;
                const offsetPosition = elementPosition - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // kalau link dari nav, sekalian set active
                if (this.classList.contains('nav-link')) {
                    setActive(targetId);
                }
            });
        });
    });
</script>

</body>
</html>
