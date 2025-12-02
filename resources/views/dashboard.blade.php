{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-5xl mx-auto py-10">
    <h1 class="text-2xl font-semibold mb-2">Admin Dashboard</h1>
    <p class="text-sm text-slate-600 mb-6">
        Selamat datang di panel admin Madrasah Aliyah Negeri Batang.
    </p>

    <div class="grid md:grid-cols-3 gap-4">
        <a href="{{ route('admin.news.index') }}"
           class="block bg-white border border-slate-200 rounded-xl p-4 hover:border-emerald-600 transition">
            <div class="text-sm font-semibold mb-1">Berita</div>
            <p class="text-xs text-slate-500">Kelola berita yang tampil di landing page.</p>
        </a>

        <a href="{{ route('admin.gallery.index') }}"
           class="block bg-white border border-slate-200 rounded-xl p-4 hover:border-emerald-600 transition">
            <div class="text-sm font-semibold mb-1">Galeri</div>
            <p class="text-xs text-slate-500">Kelola foto kegiatan madrasah.</p>
        </a>

        <a href="{{ route('admin.settings.edit') }}"
           class="block bg-white border border-slate-200 rounded-xl p-4 hover:border-emerald-600 transition">
            <div class="text-sm font-semibold mb-1">Pengaturan Madrasah</div>
            <p class="text-xs text-slate-500">Ubah nama sekolah, alamat, visi–misi, info PPDB, dll.</p>
        </a>
    </div>
</div>
@endsection
