<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CommitteeMemberController extends Controller
{
    /**
     * Menampilkan seluruh anggota panitia.
     */
    public function index(): View
    {
        $committeeMembers = CommitteeMember::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.committee-members.index', compact('committeeMembers'));
    }

    /**
     * Menampilkan formulir penambahan anggota panitia.
     */
    public function create(): View
    {
        return view('admin.committee-members.create');
    }

    /**
     * Menyimpan anggota panitia baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'position' => ['nullable', 'string', 'max:255'],
            'division' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        // Simpan foto ke storage/app/public/committee-members.
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('committee-members', 'public');
        }

        // Checkbox yang tidak dicentang tidak mengirim nilai.
        $validated['is_active'] = $request->boolean('is_active');

        CommitteeMember::create($validated);

        return redirect()
            ->route('admin.committee-members.index')
            ->with('success', 'Anggota panitia berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir pengeditan anggota panitia.
     */
    public function edit(CommitteeMember $committeeMember): View
    {
        return view('admin.committee-members.edit', compact('committeeMember'));
    }

    /**
     * Memperbarui data anggota panitia.
     */
    public function update(
        Request $request,
        CommitteeMember $committeeMember
    ): RedirectResponse {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'position' => ['nullable', 'string', 'max:255'],
            'division' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        // Jika ada foto baru, hapus foto lama lalu simpan foto baru.
        if ($request->hasFile('photo')) {
            if ($committeeMember->photo) {
                Storage::disk('public')->delete($committeeMember->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('committee-members', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');

        $committeeMember->update($validated);

        return redirect()
            ->route('admin.committee-members.index')
            ->with('success', 'Data anggota panitia berhasil diperbarui.');
    }

    /**
     * Menghapus anggota panitia.
     * Penugasan PJ terkait akan tetap tersimpan sebagai data PJ manual.
     */
    public function destroy(CommitteeMember $committeeMember): RedirectResponse
    {
        // Hapus foto dari penyimpanan jika tersedia.
        if ($committeeMember->photo) {
            Storage::disk('public')->delete($committeeMember->photo);
        }

        // Relasi PJ menggunakan nullOnDelete pada foreign key.
        $committeeMember->delete();

        return redirect()
            ->route('admin.committee-members.index')
            ->with('success', 'Anggota panitia berhasil dihapus.');
    }
}
