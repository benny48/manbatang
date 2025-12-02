<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Galeri
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg border border-slate-200">
                <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-slate-600">
                        Kelola foto yang tampil di galeri landing page.
                    </p>
                    <div class="text-right">
                        <a href="{{ route('admin.gallery.create') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                            + Tambah Foto
                        </a>
                    </div>
                </div>

                @if (session('success'))
                    <div class="px-4 pt-4">
                        <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <div class="p-4">
                    @if ($items->isEmpty())
                        <p class="text-sm text-slate-500">
                            Belum ada foto galeri. Klik tombol <span class="font-semibold">“Tambah Foto”</span> di kanan atas.
                        </p>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                            @foreach ($items as $gallery)
                                <div class="bg-slate-50 border border-slate-200 rounded-xl overflow-hidden flex flex-col">
                                    @if ($gallery->image_path)
                                        <img src="{{ asset('storage/'.$gallery->image_path) }}"
                                             alt="{{ $gallery->title }}"
                                             class="w-full h-36 object-cover">
                                    @endif
                                    <div class="p-3 flex-1 flex flex-col">
                                        <div class="text-sm font-semibold text-slate-800 line-clamp-2">
                                            {{ $gallery->title }}
                                        </div>
                                        @if ($gallery->description)
                                            <div class="text-xs text-slate-500 line-clamp-2 mt-1">
                                                {{ $gallery->description }}
                                            </div>
                                        @endif

                                        <div class="mt-2 text-[11px] text-slate-500">
                                            @if ($gallery->taken_at)
                                                Diambil: {{ $gallery->taken_at->format('d M Y') }}
                                            @else
                                                Diunggah: {{ $gallery->created_at->format('d M Y') }}
                                            @endif
                                        </div>

                                        <div class="mt-1">
                                            @if ($gallery->is_visible)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 text-emerald-700">
                                                    Tampil
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] bg-slate-200 text-slate-700">
                                                    Disembunyikan
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-3 flex justify-between gap-2 text-xs">
                                            <a href="{{ route('admin.gallery.edit', $gallery) }}"
                                               class="inline-flex items-center px-2.5 py-1 rounded-md border border-slate-300 hover:bg-slate-50">
                                                Edit
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.gallery.destroy', $gallery) }}"
                                                  onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-2.5 py-1 rounded-md border border-red-300 text-red-600 hover:bg-red-50">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
