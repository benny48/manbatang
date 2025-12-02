<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $leader->exists ? 'Edit Pimpinan Madrasah' : 'Tambah Pimpinan Madrasah' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-lg font-semibold">
                            {{ $leader->exists ? 'Edit Data Pimpinan' : 'Tambah Data Pimpinan' }}
                        </h1>
                        <p class="text-xs text-slate-500">
                            Data ini akan tampil di section pimpinan madrasah di landing page.
                        </p>
                    </div>
                    <a href="{{ route('admin.leaders.index') }}"
                       class="inline-flex items-center px-3 py-1.5 text-xs rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                        ← Kembali
                    </a>
                </div>

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-3 text-sm text-red-700">
                        <div class="font-semibold mb-1">Ada kesalahan:</div>
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ $leader->exists ? route('admin.leaders.update', $leader) : route('admin.leaders.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf
                    @if($leader->exists)
                        @method('PUT')
                    @endif

                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                        <input type="text" name="name"
                               value="{{ old('name', $leader->name) }}"
                               class="block w-full rounded-md border-slate-300 text-sm
                                      focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    {{-- Jabatan --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jabatan</label>
                        <input type="text" name="position"
                               value="{{ old('position', $leader->position) }}"
                               class="block w-full rounded-md border-slate-300 text-sm
                                      focus:border-emerald-500 focus:ring-emerald-500">
                        <p class="mt-1 text-xs text-slate-400">
                            Contoh: Kepala Madrasah, Wakil Kepala Bidang Kurikulum, dsb.
                        </p>
                    </div>

                    {{-- Atasan langsung (parent_id) --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Atasan Langsung
                            <span class="text-xs text-slate-400">(opsional)</span>
                        </label>
                        <select name="parent_id"
                                class="block w-full rounded-md border-slate-300 text-sm
                                       focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Tidak ada (pimpinan tertinggi)</option>
                            @foreach($parents as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ (string) old('parent_id', $leader->parent_id) === (string) $parent->id ? 'selected' : '' }}>
                                    {{ $parent->position }} — {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-400">
                            Pilih atasan langsung untuk membuat bagan hirarki (misalnya:
                            Kepala Madrasah → Wakil Kepala → Kepala Urusan, dll).
                        </p>
                    </div>

                    {{-- Foto --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-start">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Foto</label>
                            <input type="file" name="photo"
                                   class="block w-full text-sm text-slate-700
                                          file:mr-3 file:py-1.5 file:px-3
                                          file:rounded-md file:border-0
                                          file:bg-emerald-600 file:text-white
                                          hover:file:bg-emerald-700">
                            <p class="mt-1 text-xs text-slate-400">
                                Disarankan rasio 3:4, ukuran maks 2 MB.
                            </p>
                        </div>

                        @if ($leader->photo_path)
                            <div class="mt-2 md:mt-0">
                                <p class="text-xs text-slate-500 mb-1">Foto saat ini:</p>
                                <img src="{{ asset('storage/'.$leader->photo_path) }}"
                                     class="w-24 h-32 object-cover rounded-md border border-slate-200">
                            </div>
                        @endif
                    </div>

                    {{-- Urutan + visible --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Urutan Tampil</label>
                            <input type="number" name="sort_order" min="0"
                                   value="{{ old('sort_order', $leader->sort_order ?? 0) }}"
                                   class="block w-full rounded-md border-slate-300 text-sm
                                          focus:border-emerald-500 focus:ring-emerald-500">
                            <p class="mt-1 text-xs text-slate-400">
                                Angka lebih kecil akan tampil lebih dulu.
                            </p>
                        </div>
                        <div class="pt-5">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" name="is_visible" value="1"
                                       @checked(old('is_visible', $leader->is_visible ?? true))
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Tampilkan di landing page</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-md
                                       bg-emerald-600 text-white hover:bg-emerald-700
                                       focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1">
                            💾
                            <span>{{ $leader->exists ? 'Simpan Perubahan' : 'Simpan Data Pimpinan' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
