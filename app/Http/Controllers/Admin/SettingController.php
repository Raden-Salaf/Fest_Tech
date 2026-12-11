<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan website.
     */
    public function index()
    {
        // Ambil satu konfigurasi utama website.
        $setting = SiteSetting::current();

        return view('admin.settings.index', compact('setting'));
    }

    /**
     * Memperbarui konfigurasi website.
     */
    public function update(Request $request)
    {
        $setting = SiteSetting::current();

        // Validasi identitas navbar, footer, dan informasi website.
        $validated = $request->validate([
            // Identitas navbar boleh dikosongkan.
            'site_name' => ['nullable', 'string', 'max:255'],
            'site_tagline' => ['nullable', 'string', 'max:255'],

            // Identitas footer memiliki penyimpanan teks sendiri.
            'footer_brand_name' => ['nullable', 'string', 'max:255'],
            'footer_brand_tagline' => ['nullable', 'string', 'max:255'],
            'footer_description' => ['nullable', 'string', 'max:1000'],
            'footer_copyright' => ['nullable', 'string', 'max:255'],

            // Setiap logo memiliki input dan penyimpanan terpisah.
            'logo_unusia' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'footer_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Favicon tetap dikelola secara terpisah.
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],

            // Informasi kontak.
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_address' => ['nullable', 'string', 'max:1000'],

            // Media sosial.
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
        ]);

        // Kolom nama navbar di database tidak nullable.
        // Karena itu, input kosong disimpan sebagai string kosong.
        $validated['site_name'] = $validated['site_name'] ?? '';

        // File dikelola terpisah agar tidak masuk mass assignment teks.
        $fileFields = [
            'logo_unusia',
            'logo',
            'footer_logo',
            'favicon',
        ];

        foreach ($fileFields as $field) {
            unset($validated[$field]);
        }

        // Simpan setiap file secara independen.
        foreach ($fileFields as $field) {
            if (!$request->hasFile($field)) {
                // Jika tidak ada upload baru, pertahankan file lama.
                continue;
            }

            // Simpan file baru terlebih dahulu.
            $newFile = $request->file($field)
                ->store('site-settings', 'public');

            // Hapus file lama hanya untuk kolom yang sedang diperbarui.
            $oldFile = $setting->{$field};

            if ($oldFile) {
                Storage::disk('public')->delete($oldFile);
            }

            // Perbarui hanya kolom logo yang sesuai.
            $validated[$field] = $newFile;
        }

        // Simpan perubahan teks dan file.
        $setting->update($validated);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}
