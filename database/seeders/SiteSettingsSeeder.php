<?php

namespace Database\Seeders;

use App\Models\ProfileSection;
use Illuminate\Database\Seeder;

class SiteSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // Branding
            'logo'              => null,
            'nama_instansi'     => 'Balai K3 Medan',
            'tagline_instansi'  => 'Medan',

            // Footer
            'footer_deskripsi'       => 'Mewujudkan tenaga kerja yang sehat, selamat, dan produktif melalui pelayanan K3 yang unggul dan terpercaya di wilayah Sumatera Utara.',
            'footer_alamat'          => 'Jl. Medan - Binjai Km. 10,5 No. 12, Medan, Sumatera Utara',
            'footer_telepon'         => '(061) 1234567',
            'footer_email'           => 'info@balaik3medan.go.id',
            'footer_jam'             => 'Senin – Jumat, 08.00 – 16.00 WIB',
            'footer_copyright'       => 'Balai K3 Medan — Kementerian Ketenagakerjaan RI. Hak cipta dilindungi.',
            'footer_tautan_terkait'  => json_encode([
                ['label' => 'Kementerian Ketenagakerjaan RI', 'url' => 'https://kemnaker.go.id'],
                ['label' => 'Ditjen PPK & K3',                'url' => '#'],
                ['label' => 'Pemprov Sumatera Utara',         'url' => '#'],
                ['label' => 'BPJS Ketenagakerjaan',           'url' => '#'],
                ['label' => 'Portal K3 Nasional',             'url' => '#'],
            ], JSON_UNESCAPED_UNICODE),
            'gmaps_embed_url'  => '',

            // Header images (kosong = pakai gradient default)
            'header_img_home'     => null,
            'header_img_profil'   => null,
            'header_img_layanan'  => null,
            'header_img_dokumen'  => null,
            'header_img_berita'   => null,
            'header_img_kontak'   => null,
        ];

        foreach ($data as $key => $value) {
            ProfileSection::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
