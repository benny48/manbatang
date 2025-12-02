<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $news->exists ? 'Edit Berita' : 'Tambah Berita' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-semibold">
                        {{ $news->exists ? 'Edit Berita' : 'Tambah Berita Baru' }}
                    </h1>
                    <p class="text-sm text-slate-500">
                        Berita akan tampil di halaman landing MAN Batang.
                    </p>
                </div>
                <a href="{{ route('admin.news.index') }}"
                   class="inline-flex items-center px-3 py-1.5 text-sm rounded-md border border-slate-300 bg-white hover:bg-slate-50">
                    ← Kembali ke daftar berita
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
                  action="{{ $news->exists ? route('admin.news.update', $news) : route('admin.news.store') }}"
                  class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 space-y-6">
                @csrf
                @if($news->exists)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="md:col-span-2 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Judul Berita</label>
                            <input type="text" name="title" value="{{ old('title', $news->title) }}"
                                   class="block w-full rounded-md border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Ringkasan Singkat (Excerpt)
                                <span class="text-xs text-slate-400">(optional)</span>
                            </label>
                            <textarea name="excerpt" rows="2"
                                      class="block w-full rounded-md border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-sm">{{ old('excerpt', $news->excerpt) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Isi Berita</label>
                            <textarea id="body-editor" name="body" rows="10"
                                    class="block w-full rounded-md border-slate-300 focus:border-emerald-600 focus:ring-emerald-600 text-sm">{{ old('body', $news->body) }}</textarea>
                            <p class="mt-1 text-xs text-slate-400">
                                Anda bisa menggunakan bold, list, dan link langsung dari editor.
                            </p>
                        </div>

                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Cover / Thumbnail</label>
                            <input type="file" name="cover"
                                   class="block w-full text-sm text-slate-700 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-emerald-600 file:text-white hover:file:bg-emerald-700">
                            @if ($news->cover_image_path)
                                <div class="mt-2">
                                    <p class="text-xs text-slate-500 mb-1">Preview saat ini:</p>
                                    <img src="{{ asset('storage/'.$news->cover_image_path) }}"
                                         class="w-full rounded-md border border-slate-200">
                                </div>
                            @endif
                        </div>

                        <div class="border-t border-slate-200 pt-3 space-y-3">
                            <label class="inline-flex items-center gap-2 text-sm">
                                <input type="checkbox" name="is_published" value="1"
                                       @checked(old('is_published', $news->is_published))
                                       class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-600">
                                <span>Publikasikan berita ini</span>
                            </label>

                            @if ($news->published_at)
                                <p class="text-xs text-slate-500">
                                    Terpublikasi sejak: {{ $news->published_at->format('d M Y H:i') }}
                                </p>
                            @endif
                        </div>

                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center w-full px-4 py-2.5 text-sm font-medium rounded-md bg-emerald-600 text-white hover:bg-emerald-700">
                                {{ $news->exists ? 'Simpan Perubahan' : 'Simpan & Publikasikan' }}
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    {{-- CKEditor 5 WYSIWYG editor --}}
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            ClassicEditor
                .create(document.querySelector('#body-editor'), {
                    toolbar: [
                        'undo', 'redo', '|',
                        'heading', '|',
                        'bold', 'italic', 'underline', '|',
                        'bulletedList', 'numberedList', '|',
                        'link', 'insertTable'
                    ]
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
</x-app-layout>
