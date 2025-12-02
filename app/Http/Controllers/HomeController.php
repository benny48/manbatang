<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Leader;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Landing page
    public function index()
    {
        $setting = SiteSetting::first(); // dari seeder

        $latestNews = News::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        $gallery = Gallery::where('is_visible', true)
            ->latest()
            ->take(8)
            ->get();

        // Pimpinan yang ditampilkan di landing
        $leaders = Leader::where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Preview dewan guru di landing (misal 6 orang)
        $teachersPreview = Teacher::where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(6)
            ->get();

        return view('landing', [
            'setting'         => $setting,
            'latestNews'      => $latestNews,
            'gallery'         => $gallery,
            'leaders'         => $leaders,
            'teachersPreview' => $teachersPreview,
        ]);
    }

    // Detail berita
    public function showNews(string $slug)
    {
        $setting = SiteSetting::first();

        $news = News::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $otherNews = News::where('is_published', true)
            ->where('id', '!=', $news->id)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('news.show', [
            'setting'   => $setting,
            'news'      => $news,
            'otherNews' => $otherNews,
        ]);
    }

    // Halaman galeri publik
    public function gallery()
    {
        $setting = SiteSetting::first();

        $items = Gallery::where('is_visible', true)
            ->latest()
            ->paginate(16);

        return view('gallery.public-index', [
            'setting' => $setting,
            'items'   => $items,
        ]);
    }

    // Halaman penuh pimpinan madrasah
    public function leaders()
    {
        $setting = SiteSetting::first();

        $leaders = Leader::visible()
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with('childrenRecursive')
            ->get();

        return view('leaders.public-index', [
            'setting' => $setting,
            'leaders' => $leaders,
        ]);
    }

    // Halaman penuh dewan guru
    public function teachers()
    {
        $setting = SiteSetting::first();

        $teachers = Teacher::where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('teachers.public-index', [
            'setting'  => $setting,
            'teachers' => $teachers,
        ]);
    }
}
