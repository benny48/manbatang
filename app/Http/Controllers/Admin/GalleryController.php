<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $items = Gallery::latest('created_at')->paginate(12);

        return view('admin.gallery.index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        $gallery = new Gallery();

        return view('admin.gallery.form', [
            'gallery' => $gallery,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'       => ['required', 'image', 'max:4096'],
            'taken_at'    => ['nullable', 'date'],
            'is_visible'  => ['nullable', 'boolean'],
        ]);

        $gallery = new Gallery();
        $gallery->title       = $data['title'];
        $gallery->description = $data['description'] ?? null;
        $gallery->taken_at    = $data['taken_at'] ?? null;
        $gallery->is_visible  = $request->boolean('is_visible');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('gallery', 'public');
            $gallery->image_path = $path;
        }

        $gallery->save();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto galeri berhasil disimpan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.form', [
            'gallery' => $gallery,
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image'       => ['nullable', 'image', 'max:4096'],
            'taken_at'    => ['nullable', 'date'],
            'is_visible'  => ['nullable', 'boolean'],
        ]);

        $gallery->title       = $data['title'];
        $gallery->description = $data['description'] ?? null;
        $gallery->taken_at    = $data['taken_at'] ?? null;
        $gallery->is_visible  = $request->boolean('is_visible');

        if ($request->hasFile('image')) {
            if ($gallery->image_path) {
                Storage::disk('public')->delete($gallery->image_path);
            }
            $path = $request->file('image')->store('gallery', 'public');
            $gallery->image_path = $path;
        }

        $gallery->save();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image_path) {
            Storage::disk('public')->delete($gallery->image_path);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.gallery.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
