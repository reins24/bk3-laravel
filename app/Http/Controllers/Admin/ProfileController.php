<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $sections = ProfileSection::pluck('value', 'key');
        return view('admin.profile.edit', compact('sections'));
    }

    public function update(Request $request)
    {
        $request->validate([
            // Profil
            'sejarah'                    => 'required|string',
            'visi'                       => 'required|string',
            'misi'                       => 'required|string',
            'struktur_kepala_jabatan'    => 'required|string|max:255',
            'struktur_kepala_nama'       => 'required|string|max:255',
            'struktur_unit'              => 'required|array|min:1',
            'struktur_unit.*.jabatan'    => 'required|string|max:255',
            'struktur_unit.*.nama'       => 'nullable|string|max:255',
            'struktur_unit.*.jabatan_list'              => 'nullable|array',
            'struktur_unit.*.jabatan_list.*.jabatan'    => 'required|string|max:255',
            'struktur_unit.*.jabatan_list.*.orang'      => 'nullable|array',
            'struktur_unit.*.jabatan_list.*.orang.*'    => 'required|string|max:255',
            'tugas_fungsi'               => 'required|array|min:1',
            'tugas_fungsi.*.title'       => 'required|string|max:255',
            'tugas_fungsi.*.desc'        => 'required|string',
            'tugas_fungsi.*.path'        => 'nullable|string',
            // Branding
            'logo'                  => 'nullable|image|max:2048',
            'nama_instansi'         => 'required|string|max:255',
            'tagline_instansi'      => 'nullable|string|max:255',
            // Footer
            'footer_deskripsi'      => 'nullable|string',
            'footer_alamat'         => 'nullable|string',
            'footer_telepon'        => 'nullable|string|max:100',
            'footer_email'          => 'nullable|email|max:255',
            'footer_jam'            => 'nullable|string|max:255',
            'footer_copyright'      => 'nullable|string|max:500',
            'gmaps_embed_url'       => ['nullable', 'url', 'max:1000', 'regex:#^https://www\.google\.com/maps/#'],
            'footer_tautan_terkait' => 'nullable|array',
            'footer_tautan_terkait.*.label' => 'required|string|max:255',
            'footer_tautan_terkait.*.url'   => 'required|string|max:500',
            // Header images
            'header_img_home'     => 'nullable|image|max:4096',
            'header_img_home_2'   => 'nullable|image|max:4096',
            'header_img_home_3'   => 'nullable|image|max:4096',
            'header_img_profil'   => 'nullable|image|max:4096',
            'header_img_layanan'  => 'nullable|image|max:4096',
            'header_img_dokumen'  => 'nullable|image|max:4096',
            'header_img_berita'   => 'nullable|image|max:4096',
            'header_img_kontak'   => 'nullable|image|max:4096',
        ]);

        // ── Profil ──────────────────────────────────────────────────────────
        foreach (['sejarah', 'visi', 'misi'] as $key) {
            ProfileSection::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
        }

        ProfileSection::updateOrCreate(
            ['key' => 'struktur_kepala'],
            ['value' => json_encode([
                'jabatan' => $request->input('struktur_kepala_jabatan'),
                'nama'    => $request->input('struktur_kepala_nama'),
            ], JSON_UNESCAPED_UNICODE)]
        );

        ProfileSection::updateOrCreate(
            ['key' => 'struktur_unit'],
            ['value' => json_encode(
                collect($request->input('struktur_unit'))->map(fn($u) => [
                    'jabatan' => $u['jabatan'],
                    'nama'    => $u['nama'],
                    'jabatan_list' => collect($u['jabatan_list'] ?? [])->map(fn($j) => [
                        'jabatan' => $j['jabatan'],
                        'orang'   => array_values($j['orang'] ?? []),
                    ])->values()->toArray(),
                ])->values()->toArray(),
                JSON_UNESCAPED_UNICODE
            )]
        );

        $tugasFungsi = collect($request->input('tugas_fungsi'))->map(fn($item) => [
            'path'  => $item['path'] ?? '',
            'title' => $item['title'],
            'desc'  => $item['desc'],
        ])->values()->toArray();

        ProfileSection::updateOrCreate(
            ['key' => 'tugas_fungsi'],
            ['value' => json_encode($tugasFungsi, JSON_UNESCAPED_UNICODE)]
        );

        // ── Branding ─────────────────────────────────────────────────────────
        if ($request->hasFile('logo')) {
            $old = ProfileSection::getValue('logo');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('logo')->store('site', 'public');
            ProfileSection::updateOrCreate(['key' => 'logo'], ['value' => $path]);
        }

        foreach (['nama_instansi', 'tagline_instansi'] as $key) {
            ProfileSection::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
        }

        // ── Footer ───────────────────────────────────────────────────────────
        foreach (['footer_deskripsi', 'footer_alamat', 'footer_telepon', 'footer_email', 'footer_jam', 'footer_copyright', 'gmaps_embed_url'] as $key) {
            ProfileSection::updateOrCreate(['key' => $key], ['value' => $request->input($key)]);
        }

        $tautan = collect($request->input('footer_tautan_terkait', []))->map(fn($t) => [
            'label' => $t['label'],
            'url'   => $t['url'],
        ])->values()->toArray();
        ProfileSection::updateOrCreate(
            ['key' => 'footer_tautan_terkait'],
            ['value' => json_encode($tautan, JSON_UNESCAPED_UNICODE)]
        );

        // ── Header Images ────────────────────────────────────────────────────
        foreach (['header_img_home', 'header_img_home_2', 'header_img_home_3', 'header_img_profil', 'header_img_layanan', 'header_img_dokumen', 'header_img_berita', 'header_img_kontak'] as $key) {
            if ($request->hasFile($key)) {
                $old = ProfileSection::getValue($key);
                if ($old) Storage::disk('public')->delete($old);
                $path = $request->file($key)->store('site/headers', 'public');
                ProfileSection::updateOrCreate(['key' => $key], ['value' => $path]);
            }
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function deleteHeaderImage(string $key)
    {
        $allowed = [
            'header_img_home', 'header_img_home_2', 'header_img_home_3',
            'header_img_profil', 'header_img_layanan', 'header_img_dokumen',
            'header_img_berita', 'header_img_kontak',
        ];

        abort_unless(in_array($key, $allowed), 403);

        $path = ProfileSection::getValue($key);
        if ($path) {
            Storage::disk('public')->delete($path);
            ProfileSection::where('key', $key)->delete();
        }

        return redirect()->route('admin.profile.edit')->with('success', 'Gambar berhasil dihapus.');
    }
}
