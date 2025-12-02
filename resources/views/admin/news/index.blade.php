<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Berita
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg border border-slate-200">
                {{-- Header card --}}
                <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-sm text-slate-600">
                            Daftar berita yang tampil di landing page MAN Batang.
                        </p>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('admin.news.create') }}"
                           class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                            + Tambah Berita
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

                <div class="p-4 overflow-x-auto">
                    @if ($items->isEmpty())
                        <p class="text-sm text-slate-500">
                            Belum ada berita. Klik tombol <span class="font-semibold">“Tambah Berita”</span> di kanan atas.
                        </p>
                    @else
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-left text-xs uppercase text-slate-500">
                                    <th class="py-2 pr-3">Judul</th>
                                    <th class="py-2 px-3">Status</th>
                                    <th class="py-2 px-3">Dipublikasikan</th>
                                    <th class="py-2 px-3">Penulis</th>
                                    <th class="py-2 pl-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $news)
                                    <tr class="border-b border-slate-100 hover:bg-slate-50">
                                        <td class="py-2 pr-3 align-top">
                                            <div class="font-medium text-slate-800 line-clamp-2">
                                                {{ $news->title }}
                                            </div>
                                            @if ($news->excerpt)
                                                <div class="text-xs text-slate-500 line-clamp-2">
                                                    {{ $news->excerpt }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-2 px-3 align-top">
                                            @if ($news->is_published)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] bg-emerald-100 text-emerald-700">
                                                    Published
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] bg-slate-100 text-slate-600">
                                                    Draft
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-2 px-3 align-top text-xs text-slate-600">
                                            @if ($news->published_at)
                                                {{ $news->published_at->format('d M Y H:i') }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td class="py-2 px-3 align-top text-xs text-slate-600">
                                            {{ optional($news->author)->name }}
                                        </td>
                                        <td class="py-2 pl-3 align-top">
                                            <div class="flex justify-end gap-2 text-xs">
                                                <a href="{{ route('admin.news.edit', $news) }}"
                                                   class="inline-flex items-center px-2.5 py-1 rounded-md border border-slate-300 hover:bg-slate-50">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('admin.news.destroy', $news) }}"
                                                      onsubmit="return confirm('Hapus berita ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="inline-flex items-center px-2.5 py-1 rounded-md border border-red-300 text-red-600 hover:bg-red-50">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-4">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
