<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;

class SponsorController extends Controller
{
    /**
     * Menampilkan daftar sponsor aktif pada halaman publik.
     */
    public function index()
    {
        // Hanya sponsor aktif yang ditampilkan.
        // Urutan berdasarkan prioritas, lalu nama sponsor.
        $sponsors = Sponsor::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Kirim data sponsor ke halaman publik.
        return view('public.sponsor', compact('sponsors'));
    }
}
