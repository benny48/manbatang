<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-semibold">
                        {{ $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' }}
                    </h1>
                    <p class="text-sm text-slate-500">Foto akan muncul di bagian galeri landing page.</p>
                </div>
                <a href="{{ route('admin.gallery.index') }}"
                   class="inline-flex items-center px-3 py-1.5 text-sm rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                    ← Kembali ke galeri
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
                  enctype="multipart/form-data"
                  action="{{ $gallery->exists ? route('admin.gallery.update', $gallery) : route('admin.gallery.store') }}"
                  class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">
                @csrf
                @if($gallery->exists)
                    @method('PUT')
                @endif

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Judul Foto</label>
                        <input type="text" name="title" value="{{ old('title', $gallery->title) }}"
                               class="block w-full rounded-md border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">
                            Deskripsi
                            <span class="text-xs text-slate-400">(optional)</span>
                        </label>
                        <textarea name="description" rows="3"
                                  class="block w-full rounded-md border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-sm">{{ old('description', $gallery->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Foto
                                @if(!$gallery->exists)
                                    <span class="text-xs text-red-500">*</span>
                                @endif
                            </label>
                            <input type="file" name="image"
                                   class="block w-full text-sm text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-emerald-600 file:text-white hover:file:bg-emerald-700">
                            @if ($gallery->image_path)
                                <div class="mt-2">
                                    <p class="text-xs text-slate-500 mb-1">Preview saat ini:</p>
                                    <img src="{{ asset('storage/'.$gallery->image_path) }}"
                                         class="w-full rounded-md border border-slate-200">
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">
                                    Tanggal Pengambilan
                                </label>
                                <input type="date" name="taken_at"
                                       value="{{ old('taken_at', optional($gallery->taken_at)->format('Y-m-d')) }}"
                                       class="block w-full rounded-md border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                            </div>

                            <div class="pt-2">
                                <label class="inline-flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="is_visible" value="1"
                                           @checked(old('is_visible', $gallery->is_visible))
                                           class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                                    <span>Tampilkan di galeri publik</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2.5 text-sm font-medium rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                            {{ $gallery->exists ? 'Simpan Perubahan' : 'Simpan Foto' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
