<?php

namespace Database\Seeders;

use App\Models\ProfileSection;
use Illuminate\Database\Seeder;

class ProfileSectionSeeder extends Seeder
{
    public function run(): void
    {
        $tugasFungsi = json_encode([
            ['path' => 'M9 3H5a2 2 0 00-2 2v4m6-6h10a2 2 0 012 2v4M9 3v18m0 0h10a2 2 0 002-2V9M9 21H5a2 2 0 01-2-2V9m0 0h18', 'title' => 'Pengujian K3', 'desc' => 'Melaksanakan pengujian peralatan dan instalasi K3 sesuai standar yang berlaku.'],
            ['path' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'title' => 'Pemeriksaan K3', 'desc' => 'Pemeriksaan kesehatan tenaga kerja dan lingkungan kerja secara berkala.'],
            ['path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Pelatihan K3', 'desc' => 'Penyelenggaraan pelatihan dan sertifikasi kompetensi K3 bagi tenaga kerja.'],
            ['path' => 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z', 'title' => 'Kalibrasi', 'desc' => 'Layanan kalibrasi alat ukur dan alat uji K3 yang tertelusur secara nasional.'],
            ['path' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z', 'title' => 'Konsultasi K3', 'desc' => 'Pemberian konsultasi teknis K3 kepada perusahaan dan instansi terkait.'],
            ['path' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'title' => 'Audit K3', 'desc' => 'Pelaksanaan audit sistem manajemen K3 di perusahaan.'],
        ], JSON_UNESCAPED_UNICODE);

        $data = [
            'sejarah' => "Balai Keselamatan dan Kesehatan Kerja (Balai K3) Medan merupakan Unit Pelaksana Teknis (UPT) di bawah Direktorat Jenderal Pembinaan Pengawasan Ketenagakerjaan dan K3, Kementerian Ketenagakerjaan Republik Indonesia.\nDidirikan untuk melayani kebutuhan pengujian, pemeriksaan, dan pelatihan K3 di wilayah Sumatera, Balai K3 Medan berkomitmen untuk mewujudkan lingkungan kerja yang aman, sehat, dan produktif.",
            'visi'    => 'Terwujudnya tenaga kerja yang kompeten, produktif, dan terlindungi dalam lingkungan kerja yang aman dan sehat.',
            'misi'    => "Meningkatkan kualitas pelayanan pengujian dan pemeriksaan K3\nMengembangkan kompetensi SDM di bidang K3\nMendorong budaya K3 di lingkungan industri\nMemperkuat kerjasama dengan pemangku kepentingan",
            'tugas_fungsi'    => $tugasFungsi,
            'struktur_kepala' => json_encode(['jabatan' => 'Kepala Balai K3 Medan', 'nama' => 'Nama Pejabat'], JSON_UNESCAPED_UNICODE),
            'struktur_unit'   => json_encode([
                [
                    'jabatan'  => 'Subbagian Umum',
                    'nama'     => 'Nama Pejabat',
                    'anggota'  => [
                        ['jabatan' => 'Jabatan Anggota', 'nama' => 'Nama Anggota'],
                    ],
                ],
                [
                    'jabatan'  => 'Kelompok Jabatan Fungsional',
                    'nama'     => 'Nama Pejabat',
                    'anggota'  => [
                        ['jabatan' => 'Jabatan Anggota', 'nama' => 'Nama Anggota'],
                    ],
                ],
            ], JSON_UNESCAPED_UNICODE),
        ];

        foreach ($data as $key => $value) {
            ProfileSection::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
