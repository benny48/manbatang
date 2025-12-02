<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pimpinan Madrasah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200">
                <div class="px-6 py-4 flex justify-between items-center border-b border-slate-100">
                    <div>
                        <h1 class="text-lg font-semibold">Pimpinan Madrasah</h1>
                        <p class="text-xs text-slate-500">
                            Kelola data kepala madrasah, wakil kepala, dan pimpinan lainnya yang tampil di landing.
                        </p>
                    </div>
                    <a href="{{ route('admin.leaders.create') }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-md
                              bg-emerald-600 text-white hover:bg-emerald-700 shadow-sm">
                        <span class="text-sm">+</span>
                        <span>Tambah Pimpinan</span>
                    </a>
                </div>

                @if (session('success'))
                    <div class="px-6 pt-4">
                        <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-800">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                <div class="px-6 py-4">
                    @if ($items->isEmpty())
                        <p class="text-sm text-slate-500">Belum ada data pimpinan. Tambahkan minimal kepala madrasah.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 bg-slate-50">
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Foto</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Nama</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Jabatan</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Urutan</th>
                                        <th class="py-2 px-2 text-left font-medium text-slate-600">Tampil</th>
                                        <th class="py-2 px-2 text-right font-medium text-slate-600">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($items as $leader)
                                        <tr class="border-b border-slate-100">
                                            <td class="py-2 px-2">
                                                @if ($leader->photo_path)
                                                    <img src="{{ asset('storage/'.$leader->photo_path) }}"
                                                         class="w-10 h-10 rounded-full object-cover border border-slate-200" />
                                                @else
                                                    <div class="w-10 h-10 rounded-full bg-slate-200 flex items-center justify-center text-[11px] text-slate-600">
                                                        {{ \Illuminate\Support\Str::of($leader->name)->explode(' ')->map(fn($p) => mb_substr($p,0,1))->take(2)->implode('') }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="py-2 px-2">
                                                <div class="text-sm font-medium text-slate-800">{{ $leader->name }}</div>
                                            </td>
                                            <td class="py-2 px-2 text-xs text-slate-600">
                                                {{ $leader->position }}
                                            </td>
                                            <td class="py-2 px-2 text-xs text-slate-500">
                                                {{ $leader->sort_order }}
                                            </td>
                                            <td class="py-2 px-2 text-xs">
                                                @if ($leader->is_visible)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[11px]">
                                                        Tampil
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-slate-50 text-slate-500 border border-slate-100 text-[11px]">
                                                        Disembunyikan
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="py-2 px-2">
                                                <div class="flex justify-end gap-2">
                                                    <a href="{{ route('admin.leaders.edit', $leader) }}"
                                                       class="text-xs px-2 py-1 rounded border border-slate-300 hover:bg-slate-50">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('admin.leaders.destroy', $leader) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="text-xs px-2 py-1 rounded border border-red-200 text-red-600 hover:bg-red-50">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
