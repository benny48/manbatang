<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $items = News::latest('created_at')->paginate(10);

        return view('admin.news.index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        $news = new News();

        return view('admin.news.form', [
            'news' => $news,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'body'    => ['required', 'string'],
            'cover'   => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $news = new News();
        $news->title   = $data['title'];
        $news->excerpt = $data['excerpt'] ?? null;
        $news->body    = $data['body'];
        $news->slug    = Str::slug($data['title']) . '-' . Str::random(6);
        $news->is_published = $request->boolean('is_published');
        $news->published_at = $news->is_published ? now() : null;
        $news->author_id    = $request->user()->id ?? null;

        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('news', 'public');
            $news->cover_image_path = $path;
        }

        $news->save();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil disimpan.');
    }

    public function edit(News $news)
    {
        return view('admin.news.form', [
            'news' => $news,
        ]);
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'   => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'body'    => ['required', 'string'],
            'cover'   => ['nullable', 'image', 'max:2048'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $news->title   = $data['title'];
        $news->excerpt = $data['excerpt'] ?? null;
        $news->body    = $data['body'];
        $news->is_published = $request->boolean('is_published');

        if ($news->is_published && !$news->published_at) {
            $news->published_at = now();
        } elseif (!$news->is_published) {
            $news->published_at = null;
        }

        if ($request->hasFile('cover')) {
            if ($news->cover_image_path) {
                Storage::disk('public')->delete($news->cover_image_path);
            }
            $path = $request->file('cover')->store('news', 'public');
            $news->cover_image_path = $path;
        }

        $news->save();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->cover_image_path) {
            Storage::disk('public')->delete($news->cover_image_path);
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}
