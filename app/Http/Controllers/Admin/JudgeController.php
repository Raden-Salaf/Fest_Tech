<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Judge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JudgeController extends Controller
{
    /**
     * Menampilkan daftar seluruh juri beserta kompetisi yang ditanganinya.
     */
    public function index()
    {
        $judges = Judge::with('competitions')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.judges.index', compact('judges'));
    }

    /**
     * Menampilkan formulir tambah juri.
     */
    public function create()
    {
        // Admin dapat memilih satu atau beberapa kompetisi.
        $competitions = Competition::orderBy('name')->get();

        return view('admin.judges.create', compact('competitions'));
    }

    /**
     * Menyimpan data juri baru beserta relasi kompetisinya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'position' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'competitions' => ['nullable', 'array'],
            'competitions.*' => ['integer', 'distinct', 'exists:competitions,id'],
        ]);

        // Simpan foto juri ke storage publik jika tersedia.
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('judges', 'public');
        }

        // Pisahkan data kompetisi dari data profil juri.
        $competitionIds = $validated['competitions'] ?? [];
        unset($validated['competitions']);

        $judge = Judge::create($validated);

        // Hubungkan juri dengan seluruh kompetisi yang dipilih.
        $judge->competitions()->sync($competitionIds);

        return redirect()
            ->route('admin.judges.index')
            ->with('success', 'Juri berhasil ditambahkan.');
    }

    /**
     * Mengarahkan detail juri ke halaman edit.
     */
    public function show(Judge $judge)
    {
        return redirect()->route('admin.judges.edit', $judge);
    }

    /**
     * Menampilkan formulir edit juri.
     */
    public function edit(Judge $judge)
    {
        // Ambil seluruh kompetisi untuk pilihan admin.
        $competitions = Competition::orderBy('name')->get();

        // Ambil ID kompetisi yang sudah ditugaskan kepada juri.
        $selectedCompetitions = $judge->competitions()
            ->pluck('competitions.id')
            ->toArray();

        return view('admin.judges.edit', compact(
            'judge',
            'competitions',
            'selectedCompetitions'
        ));
    }

    /**
     * Memperbarui profil dan penugasan kompetisi juri.
     */
    public function update(Request $request, Judge $judge)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'position' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'expertise' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'competitions' => ['nullable', 'array'],
            'competitions.*' => ['integer', 'distinct', 'exists:competitions,id'],
        ]);

        // Ganti foto lama jika admin mengunggah foto baru.
        if ($request->hasFile('photo')) {
            if ($judge->photo) {
                Storage::disk('public')->delete($judge->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('judges', 'public');
        }

        // Pisahkan ID kompetisi dari data profil.
        $competitionIds = $validated['competitions'] ?? [];
        unset($validated['competitions']);

        $judge->update($validated);

        // Sinkronkan penugasan: tambah relasi baru dan lepaskan yang tidak dipilih.
        $judge->competitions()->sync($competitionIds);

        return redirect()
            ->route('admin.judges.index')
            ->with('success', 'Data juri berhasil diperbarui.');
    }

    /**
     * Menghapus data juri dan foto profilnya.
     */
    public function destroy(Judge $judge)
    {
        // Hapus foto dari storage jika tersedia.
        if ($judge->photo) {
            Storage::disk('public')->delete($judge->photo);
        }

        // Hapus juri. Relasi pivot ikut terhapus melalui cascade.
        $judge->delete();

        return redirect()
            ->route('admin.judges.index')
            ->with('success', 'Juri berhasil dihapus.');
    }
}
