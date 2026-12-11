<?php

namespace App\Http\Controllers;

use App\Models\CommitteeMember;
use Illuminate\View\View;

class CommitteeController extends Controller
{
    public function index(): View
    {
        // Ambil anggota panitia yang aktif untuk ditampilkan ke publik.
        $committeeMembers = CommitteeMember::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        // Kirim data anggota panitia ke halaman publik.
        return view('public.panitia.index', compact('committeeMembers'));
    }
}
