<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    /**
     * Kolom yang boleh diisi melalui mass assignment.
     */
    protected $fillable = [
        // Identitas navbar.
        'site_name',
        'site_tagline',
        'logo',
        'logo_unusia',
        'favicon',

        // Identitas footer yang terpisah dari navbar.
        'footer_logo',
        'footer_brand_name',
        'footer_brand_tagline',
        'footer_description',
        'footer_copyright',

        // Informasi kontak.
        'contact_email',
        'contact_phone',
        'contact_address',

        // Media sosial.
        'instagram_url',
        'facebook_url',
        'youtube_url',
        'tiktok_url',
    ];

    /**
     * Mengambil konfigurasi website utama.
     * Jika belum tersedia, buat satu record konfigurasi.
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'site_name' => 'FEST.TECH',
                'footer_brand_name' => 'FEST.TECH',
                'footer_brand_tagline' => 'Festival Teknologi UNUSIA',
                'footer_copyright' => 'Festival Teknologi UNUSIA. All Rights Reserved.',
            ]
        );
    }
}
