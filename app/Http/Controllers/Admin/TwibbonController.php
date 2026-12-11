<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TwibbonController extends Controller
{
    /**
     * Menampilkan seluruh kompetisi beserta konfigurasi Twibbon-nya.
     */
    public function index()
    {
        $competitions = Competition::with('twibbonTemplate')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.twibbons.index', compact('competitions'));
    }

    /**
     * Menampilkan halaman pengaturan Twibbon untuk satu kompetisi.
     */
    public function edit(Competition $competition)
    {
        // Mengambil konfigurasi Twibbon jika sudah pernah dibuat.
        $competition->load('twibbonTemplate');

        return view('admin.twibbons.edit', compact('competition'));
    }

    /**
     * Menyimpan konfigurasi baru atau memperbarui Twibbon.
     */
    public function update(Request $request, Competition $competition)
    {
        // Mengambil konfigurasi Twibbon yang sudah ada.
        $twibbon = $competition->twibbonTemplate;

        // Memvalidasi data yang dikirim dari formulir.
        $validated = $request->validate([
            'template' => [
                'nullable',
                'image',
                'mimes:png',
                'max:5120',
            ],
            'caption' => [
                'nullable',
                'string',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'template.image' => 'File template harus berupa gambar.',
            'template.mimes' => 'Template Twibbon harus menggunakan format PNG.',
            'template.max' => 'Ukuran template maksimal 5 MB.',
            'is_active.required' => 'Status Twibbon wajib dipilih.',
        ]);

        // Template wajib diunggah ketika konfigurasi pertama kali dibuat.
        if (!$twibbon && !$request->hasFile('template')) {
            throw ValidationException::withMessages([
                'template' => 'Silakan unggah template PNG untuk kompetisi ini.',
            ]);
        }

        // Siapkan data yang akan disimpan.
        $data = [
            'caption' => $validated['caption'] ?? null,
            'is_active' => $validated['is_active'],
        ];

        // Jika admin mengunggah template baru, simpan file tersebut.
        if ($request->hasFile('template')) {
            $data['template_path'] = $request->file('template')
                ->store('twibbons', 'public');
        }

        // Buat konfigurasi baru atau perbarui konfigurasi yang sudah ada.
        $competition->twibbonTemplate()->updateOrCreate(
            [
                'competition_id' => $competition->id,
            ],
            $data
        );

        // Hapus template lama setelah konfigurasi berhasil disimpan.
        if (
            $request->hasFile('template')
            && $twibbon
            && $twibbon->template_path
        ) {
            Storage::disk('public')->delete($twibbon->template_path);
        }

        return redirect()
            ->route('admin.twibbons.index')
            ->with('success', 'Pengaturan Twibbon berhasil disimpan.');
    }

    /**
     * Menghapus konfigurasi Twibbon beserta file template-nya.
     */
    public function destroy(Competition $competition)
    {
        // Ambil konfigurasi Twibbon milik kompetisi.
        $twibbon = $competition->twibbonTemplate;

        if (!$twibbon) {
            return redirect()
                ->route('admin.twibbons.index')
                ->with('error', 'Kompetisi ini belum memiliki konfigurasi Twibbon.');
        }

        // Hapus file template dari penyimpanan.
        if ($twibbon->template_path) {
            Storage::disk('public')->delete($twibbon->template_path);
        }

        // Hapus data konfigurasi Twibbon.
        $twibbon->delete();

        return redirect()
            ->route('admin.twibbons.index')
            ->with('success', 'Konfigurasi Twibbon berhasil dihapus.');
    }
}
