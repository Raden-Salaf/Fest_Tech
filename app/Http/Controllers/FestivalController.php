<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Sponsor;

class FestivalController extends Controller
{
    public function index()
    {
        // Ambil sponsor yang aktif dan urutkan berdasarkan prioritas tampil.
        $sponsors = Sponsor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Kirim data sponsor ke halaman homepage.
        return view('public.home', compact('sponsors'));
    }

    public function berita()
    {
        $news = News::published()
            ->with('author')
            ->latest('published_at')
            ->paginate(9);

        return view('public.berita', compact('news'));
    }

    public function detailBerita($slug)
    {
        $news = News::published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.berita-detail', compact('news'));
    }
}
