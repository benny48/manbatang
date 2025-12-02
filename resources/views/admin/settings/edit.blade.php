{{-- resources/views/admin/settings/edit.blade.php --}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pengaturan Madrasah
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h1 class="text-2xl font-semibold mb-1">Pengaturan Madrasah</h1>
                <p class="text-sm text-slate-500 mb-6">
                    Ubah nama sekolah, alamat, visi–misi, jadwal, dan informasi PPDB yang akan tampil di landing page.
                </p>

                @if (session('success'))
                    <div class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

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
                      action="{{ route('admin.settings.update') }}"
                      enctype="multipart/form-data"
                      class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Nama sekolah + singkatan --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Sekolah</label>
                            <input type="text" name="school_name"
                                   value="{{ old('school_name', $setting->school_name) }}"
                                   class="block w-full rounded-md border-slate-300 text-sm
                                          focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Singkatan / Nama Pendek</label>
                            <input type="text" name="school_short_name"
                                   value="{{ old('school_short_name', $setting->school_short_name) }}"
                                   class="block w-full rounded-md border-slate-300 text-sm
                                          focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                    </div>

                    {{-- Icon / logo kecil --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">
                                Icon / Logo Kecil
                            </label>
                            <input type="file" name="school_icon"
                                   class="block w-full text-sm text-slate-700
                                          file:mr-3 file:py-1.5 file:px-3
                                          file:rounded-md file:border-0
                                          file:bg-emerald-600 file:text-white
                                          hover:file:bg-emerald-700
                                          focus:outline-none">
                            <p class="mt-1 text-xs text-slate-400">
                                Disarankan gambar kotak (1:1), misalnya 256×256px. Icon ini akan tampil di header landing.
                            </p>
                        </div>

                        @if (!empty($setting->school_icon_path))
                            <div class="flex items-center gap-3">
                                <div class="text-xs text-slate-500">
                                    Preview icon saat ini:
                                </div>
                                <img src="{{ asset('storage/'.$setting->school_icon_path) }}"
                                     alt="Icon madrasah"
                                     class="w-12 h-12 rounded-full border border-slate-200 bg-white object-cover">
                            </div>
                        @endif
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                        <textarea name="address" rows="3"
                                  class="block w-full rounded-md border-slate-300 text-sm
                                         focus:border-emerald-500 focus:ring-emerald-500">{{ old('address', $setting->address) }}</textarea>
                    </div>

                    {{-- Visi misi --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Visi</label>
                            <textarea name="vision" rows="5"
                                      class="block w-full rounded-md border-slate-300 text-sm
                                             focus:border-emerald-500 focus:ring-emerald-500">{{ old('vision', $setting->vision) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Misi</label>
                            <textarea name="mission" rows="5"
                                      class="block w-full rounded-md border-slate-300 text-sm
                                             focus:border-emerald-500 focus:ring-emerald-500">{{ old('mission', $setting->mission) }}</textarea>
                            <p class="mt-1 text-xs text-slate-400">
                                Bisa pakai format poin per baris, nanti di landing kita pecah per baris.
                            </p>
                        </div>
                    </div>

                    {{-- Jadwal & PPDB --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Jadwal / Informasi Waktu</label>
                            <textarea name="schedule_info" rows="4"
                                      class="block w-full rounded-md border-slate-300 text-sm
                                             focus:border-emerald-500 focus:ring-emerald-500">{{ old('schedule_info', $setting->schedule_info) }}</textarea>
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Info PPDB Singkat</label>
                                <textarea name="ppdb_info" rows="3"
                                          class="block w-full rounded-md border-slate-300 text-sm
                                                 focus:border-emerald-500 focus:ring-emerald-500">{{ old('ppdb_info', $setting->ppdb_info) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">
                                    No WhatsApp PPDB (format 62xxx)
                                </label>
                                <input type="text" name="ppdb_whatsapp"
                                       value="{{ old('ppdb_whatsapp', $setting->ppdb_whatsapp) }}"
                                       class="block w-full rounded-md border-slate-300 text-sm
                                              focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">
                                    URL Form PPDB Online
                                </label>
                                <input type="url" name="ppdb_form_url"
                                       value="{{ old('ppdb_form_url', $setting->ppdb_form_url) }}"
                                       class="block w-full rounded-md border-slate-300 text-sm
                                              focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium rounded-md
                                       bg-emerald-600 text-white hover:bg-emerald-700
                                       focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1">
                            <span>💾</span>
                            <span>Simpan Pengaturan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
