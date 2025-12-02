<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $teacher->exists ? 'Edit Data Guru' : 'Tambah Data Guru' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <div class="mb-4 flex justify-between items-center">
                    <div>
                        <h1 class="text-lg font-semibold">
                            {{ $teacher->exists ? 'Edit Data Guru' : 'Tambah Data Guru' }}
                        </h1>
                        <p class="text-xs text-slate-500">
                            Data ini akan ditampilkan di halaman Dewan Guru.
                        </p>
                    </div>
                    <a href="{{ route('admin.teachers.index') }}"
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
                      action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}"
                      class="space-y-4">
                    @csrf
                    @if($teacher->exists)
                        @method('PUT')
                    @endif

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                        <input type="text" name="name"
                               value="{{ old('name', $teacher->name) }}"
                               class="block w-full rounded-md border-slate-300 text-sm
                                      focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">NIP</label>
                        <input type="text" name="nip"
                               value="{{ old('nip', $teacher->nip) }}"
                               class="block w-full rounded-md border-slate-300 text-sm
                                      focus:border-emerald-500 focus:ring-emerald-500">
                        <p class="mt-1 text-xs text-slate-400">Boleh dikosongkan jika tidak ada.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Mata Pelajaran</label>
                        <input type="text" name="subject"
                               value="{{ old('subject', $teacher->subject) }}"
                               class="block w-full rounded-md border-slate-300 text-sm
                                      focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Urutan Tampil</label>
                            <input type="number" name="sort_order" min="0"
                                   value="{{ old('sort_order', $teacher->sort_order ?? 0) }}"
                                   class="block w-full rounded-md border-slate-300 text-sm
                                          focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                        <div class="pt-5">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" name="is_visible" value="1"
                                       @checked(old('is_visible', $teacher->is_visible ?? true))
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                <span>Tampilkan di halaman Dewan Guru</span>
                            </label>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-md
                                       bg-emerald-600 text-white hover:bg-emerald-700
                                       focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1">
                            💾
                            <span>{{ $teacher->exists ? 'Simpan Perubahan' : 'Simpan Data Guru' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
