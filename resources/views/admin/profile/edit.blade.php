@extends('admin.layout')
@section('page-title', 'Profil Instansi')

@section('content')
{{-- Hidden form for header image deletion (outside main form to avoid nesting) --}}
<form id="delete-header-form" method="POST" action="" class="hidden">
    @csrf @method('DELETE')
</form>

<div class="max-w-4xl">
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf @method('PUT')

        {{-- Branding & Logo --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Branding &amp; Logo</h3>
            <div class="space-y-4">
                <div class="flex flex-col gap-1">
                    <label class="text-sm font-medium text-gray-700">Logo Instansi <span class="text-gray-400 text-xs">(PNG/JPG/SVG, maks 2MB)</span></label>
                    @if($sections['logo'] ?? null)
                        <img src="{{ Storage::url($sections['logo']) }}" alt="Logo" class="h-16 w-auto object-contain mb-1 rounded border border-gray-200 p-1 bg-white">
                    @endif
                    <input type="file" name="logo" accept="image/*"
                           class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    @error('logo') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="nama_instansi" label="Nama Instansi"
                        :value="$sections['nama_instansi'] ?? 'Balai K3 Medan'" :required="true" />
                    <x-form-input name="tagline_instansi" label="Tagline / Sub-nama"
                        :value="$sections['tagline_instansi'] ?? 'Medan'" />
                </div>
            </div>
        </x-card>

        {{-- Footer --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Pengaturan Footer</h3>
            <div class="space-y-4">
                <x-form-textarea name="footer_deskripsi" label="Deskripsi Singkat"
                    :value="$sections['footer_deskripsi'] ?? ''" rows="3" />
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <x-form-input name="footer_telepon" label="Telepon"
                        :value="$sections['footer_telepon'] ?? ''" />
                    <x-form-input name="footer_email" label="Email" type="email"
                        :value="$sections['footer_email'] ?? ''" />
                </div>
                <x-form-textarea name="footer_alamat" label="Alamat"
                    :value="$sections['footer_alamat'] ?? ''" rows="2" />
                <x-form-input name="footer_jam" label="Jam Operasional"
                    :value="$sections['footer_jam'] ?? ''" />
                <x-form-input name="footer_copyright" label="Teks Copyright"
                    :value="$sections['footer_copyright'] ?? ''" />
                <x-form-input name="gmaps_embed_url" label="Google Maps Embed URL"
                    :value="$sections['gmaps_embed_url'] ?? ''"
                    placeholder="https://www.google.com/maps/embed?pb=..." />
                <p class="text-xs text-gray-400">Buka Google Maps → Share → Embed a map → salin URL dari atribut src iframe.</p>

                {{-- Tautan Terkait --}}
                <div>
                    <p class="text-sm font-medium text-gray-700 mb-2">Tautan Terkait</p>
                    @php $tautanTerkait = json_decode($sections['footer_tautan_terkait'] ?? '[]', true) ?: []; @endphp
                    <div class="space-y-2" id="tautan-rows">
                        @foreach($tautanTerkait as $ti => $tautan)
                            <div class="flex items-end gap-2 tautan-row">
                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <x-form-input name="footer_tautan_terkait[{{ $ti }}][label]" label="Label"
                                        :value="old('footer_tautan_terkait.'.$ti.'.label', $tautan['label'] ?? '')" :required="true" />
                                    <x-form-input name="footer_tautan_terkait[{{ $ti }}][url]" label="URL"
                                        :value="old('footer_tautan_terkait.'.$ti.'.url', $tautan['url'] ?? '')" :required="true" />
                                </div>
                                <button type="button" onclick="removeRow(this)"
                                    class="mb-1 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="addTautan()"
                        class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-medium">+ Tambah Tautan</button>
                </div>
            </div>
        </x-card>

        {{-- Gambar Header Halaman --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Gambar Header Halaman</h3>
            <p class="text-xs text-gray-400 mb-4">Gambar akan ditampilkan sebagai background di belakang overlay gelap. Kosongkan untuk pakai gradient default. Maks 4MB per gambar.</p>

            {{-- Beranda Slideshow --}}
            <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                <p class="text-sm font-semibold text-blue-700 mb-3">Beranda (Slideshow — berganti tiap 4 detik)</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach([
                        ['key' => 'header_img_home',   'label' => 'Foto 1 (utama)'],
                        ['key' => 'header_img_home_2', 'label' => 'Foto 2'],
                        ['key' => 'header_img_home_3', 'label' => 'Foto 3'],
                    ] as $page)
                        <div class="flex flex-col gap-1">
                            <label class="text-sm font-medium text-gray-700">{{ $page['label'] }}</label>
                            @if($sections[$page['key']] ?? null)
                                <div class="relative mb-1">
                                    <img src="{{ Storage::url($sections[$page['key']]) }}" alt=""
                                         class="h-20 w-full object-cover rounded border border-gray-200">
                                    <button type="button"
                                            onclick="deleteHeaderImage('{{ route('admin.profile.header-image.delete', $page['key']) }}')"
                                            class="absolute top-1 right-1 w-6 h-6 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white shadow"
                                            title="Hapus gambar">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            @endif
                            <input type="file" name="{{ $page['key'] }}" accept="image/*"
                                   class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            @error($page['key']) <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Halaman lainnya --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                @foreach([
                    ['key' => 'header_img_profil',  'label' => 'Profil'],
                    ['key' => 'header_img_layanan', 'label' => 'Layanan K3'],
                    ['key' => 'header_img_dokumen', 'label' => 'Informasi Publik'],
                    ['key' => 'header_img_berita',  'label' => 'Berita'],
                    ['key' => 'header_img_kontak',  'label' => 'Hubungi Kami'],
                ] as $page)
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-medium text-gray-700">{{ $page['label'] }}</label>
                        @if($sections[$page['key']] ?? null)
                            <div class="relative mb-1">
                                <img src="{{ Storage::url($sections[$page['key']]) }}" alt=""
                                     class="h-20 w-full object-cover rounded border border-gray-200">
                                <button type="button"
                                        onclick="deleteHeaderImage('{{ route('admin.profile.header-image.delete', $page['key']) }}')"
                                        class="absolute top-1 right-1 w-6 h-6 flex items-center justify-center rounded-full bg-red-500 hover:bg-red-600 text-white shadow"
                                        title="Hapus gambar">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                        @endif
                        <input type="file" name="{{ $page['key'] }}" accept="image/*"
                               class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        @error($page['key']) <p class="text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        </x-card>

        {{-- Sejarah --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Sejarah</h3>
            <x-form-textarea name="sejarah" label="Teks Sejarah"
                :value="$sections['sejarah'] ?? ''"
                rows="6"
                :required="true" />
            <p class="text-xs text-gray-400 mt-1">Tiap baris baru akan ditampilkan sebagai paragraf terpisah.</p>
        </x-card>

        {{-- Visi & Misi --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Visi &amp; Misi</h3>
            <div class="space-y-4">
                <x-form-textarea name="visi" label="Visi"
                    :value="$sections['visi'] ?? ''"
                    rows="3"
                    :required="true" />
                <x-form-textarea name="misi" label="Misi"
                    :value="$sections['misi'] ?? ''"
                    rows="6"
                    :required="true" />
                <p class="text-xs text-gray-400">Tiap baris = satu poin misi.</p>
            </div>
        </x-card>

        {{-- Tugas & Fungsi --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Tugas &amp; Fungsi</h3>
            @php $tugasFungsi = json_decode($sections['tugas_fungsi'] ?? '[]', true) ?: []; @endphp
            <div class="space-y-4" id="tugas-fungsi-rows">
                @foreach($tugasFungsi as $i => $item)
                    <div class="border border-gray-200 rounded-lg p-4 space-y-3 tf-row">
                        <div class="flex items-center justify-between">
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Item {{ $i + 1 }}</p>
                            <button type="button" onclick="removeRow(this)"
                                class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <input type="hidden" name="tugas_fungsi[{{ $i }}][path]" value="{{ old("tugas_fungsi.$i.path", $item['path'] ?? '') }}">
                        <x-form-input
                            name="tugas_fungsi[{{ $i }}][title]"
                            label="Judul"
                            :value="old('tugas_fungsi.'.$i.'.title', $item['title'] ?? '')"
                            :required="true" />
                        <x-form-textarea
                            name="tugas_fungsi[{{ $i }}][desc]"
                            label="Deskripsi"
                            :value="old('tugas_fungsi.'.$i.'.desc', $item['desc'] ?? '')"
                            rows="2"
                            :required="true" />
                    </div>
                @endforeach
            </div>
            <button type="button" onclick="addTugasFungsi()"
                class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-medium">+ Tambah Tugas &amp; Fungsi</button>
        </x-card>

        {{-- Struktur Organisasi --}}
        <x-card>
            <h3 class="text-base font-semibold text-gray-800 mb-4">Struktur Organisasi</h3>
            @php
                $kepala = json_decode($sections['struktur_kepala'] ?? '{}', true) ?: [];
                $units  = json_decode($sections['struktur_unit']   ?? '[]', true) ?: [];
            @endphp

            {{-- Kepala --}}
            <div class="border border-blue-200 bg-blue-50 rounded-lg p-4 mb-4">
                <p class="text-xs font-semibold text-blue-600 uppercase tracking-wide mb-3">Pimpinan</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <x-form-input name="struktur_kepala_jabatan" label="Jabatan"
                        :value="old('struktur_kepala_jabatan', $kepala['jabatan'] ?? 'Kepala Balai K3 Medan')"
                        :required="true" />
                    <x-form-input name="struktur_kepala_nama" label="Nama"
                        :value="old('struktur_kepala_nama', $kepala['nama'] ?? '')"
                        :required="true" />
                </div>
            </div>

            {{-- Unit-unit --}}
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Unit di bawahnya</p>
            <div class="space-y-4" id="struktur-units">
                @foreach($units as $ui => $unit)
                    <div class="border border-gray-200 rounded-lg p-4 unit-row">
                        <div class="flex items-start gap-2 mb-3">
                            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <x-form-input name="struktur_unit[{{ $ui }}][jabatan]" label="Jabatan Unit"
                                    :value="old('struktur_unit.'.$ui.'.jabatan', $unit['jabatan'] ?? '')"
                                    :required="true" />
                                <x-form-input name="struktur_unit[{{ $ui }}][nama]" label="Nama Kepala Unit (opsional)"
                                    :value="old('struktur_unit.'.$ui.'.nama', $unit['nama'] ?? '')" />
                            </div>
                            <button type="button" onclick="removeRow(this)"
                                class="mt-6 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus Unit">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        {{-- Jabatan-jabatan --}}
                        <div class="ml-4 border-l-2 border-blue-100 pl-4">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Jabatan</p>
                            <div class="space-y-3" id="jabatan-list-{{ $ui }}">
                                @foreach($unit['jabatan_list'] ?? [] as $ji => $jabPos)
                                    <div class="border border-gray-100 rounded-lg p-3 jabatan-pos-row">
                                        <div class="flex items-end gap-2 mb-2">
                                            <div class="flex-1">
                                                <x-form-input name="struktur_unit[{{ $ui }}][jabatan_list][{{ $ji }}][jabatan]" label="Nama Jabatan"
                                                    :value="old('struktur_unit.'.$ui.'.jabatan_list.'.$ji.'.jabatan', $jabPos['jabatan'] ?? '')"
                                                    :required="true" />
                                            </div>
                                            <button type="button" onclick="removeRow(this)"
                                                class="mb-1 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus Jabatan">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <div class="space-y-1 ml-3 border-l border-gray-200 pl-3" id="orang-{{ $ui }}-{{ $ji }}">
                                            @foreach($jabPos['orang'] ?? [] as $oi => $nama)
                                                <div class="flex items-end gap-2 orang-row">
                                                    <div class="flex-1">
                                                        <x-form-input name="struktur_unit[{{ $ui }}][jabatan_list][{{ $ji }}][orang][{{ $oi }}]" label="Nama"
                                                            :value="old('struktur_unit.'.$ui.'.jabatan_list.'.$ji.'.orang.'.$oi, $nama)"
                                                            :required="true" />
                                                    </div>
                                                    <button type="button" onclick="removeRow(this)"
                                                        class="mb-1 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus Orang">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" onclick="addOrang({{ $ui }}, {{ $ji }})"
                                            class="mt-1 ml-3 text-xs text-blue-400 hover:text-blue-600 font-medium">+ Tambah Orang</button>
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" onclick="addJabatan({{ $ui }})"
                                class="mt-2 text-xs text-blue-500 hover:text-blue-700 font-medium">+ Tambah Jabatan</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" onclick="addUnit()"
                class="mt-3 text-sm text-blue-600 hover:text-blue-800 font-medium">+ Tambah Unit</button>
        </x-card>

        <div class="flex gap-3">
            <x-button type="submit">Simpan Perubahan</x-button>
        </div>
    </form>
</div>

<script>
function deleteHeaderImage(url) {
    if (!confirm('Hapus gambar ini?')) return;
    const form = document.getElementById('delete-header-form');
    form.action = url;
    form.submit();
}

function removeRow(btn) {
    btn.closest('.tautan-row, .unit-row, .tf-row, .jabatan-pos-row, .orang-row').remove();
}

let tautanCount = {{ count(json_decode($sections['footer_tautan_terkait'] ?? '[]', true) ?: []) }};
function addTautan() {
    const i = tautanCount++;
    const container = document.getElementById('tautan-rows');
    const div = document.createElement('div');
    div.className = 'flex items-end gap-2 tautan-row';
    div.innerHTML = `
        <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2">
            ${inputHtml(`footer_tautan_terkait[${i}][label]`, 'Label')}
            ${inputHtml(`footer_tautan_terkait[${i}][url]`, 'URL')}
        </div>
        <button type="button" onclick="removeRow(this)"
            class="mb-1 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    container.appendChild(div);
}

let tfCount = {{ count(json_decode($sections['tugas_fungsi'] ?? '[]', true) ?: []) }};
function addTugasFungsi() {
    const i = tfCount++;
    const container = document.getElementById('tugas-fungsi-rows');
    const div = document.createElement('div');
    div.className = 'border border-gray-200 rounded-lg p-4 space-y-3 tf-row';
    div.innerHTML = `
        <div class="flex items-center justify-between">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Item ${i + 1}</p>
            <button type="button" onclick="removeRow(this)"
                class="p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <input type="hidden" name="tugas_fungsi[${i}][path]" value="">
        ${inputHtml(`tugas_fungsi[${i}][title]`, 'Judul')}
        <div class="flex flex-col gap-1">
            <label class="text-sm font-medium text-gray-700">Deskripsi <span class="text-red-500">*</span></label>
            <textarea name="tugas_fungsi[${i}][desc]" rows="2" required
                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
        </div>`;
    container.appendChild(div);
}

const jabatanCount = {};
const orangCount = {};
@foreach(json_decode($sections['struktur_unit'] ?? '[]', true) ?: [] as $ui => $unit)
    jabatanCount[{{ $ui }}] = {{ count($unit['jabatan_list'] ?? []) }};
    @foreach($unit['jabatan_list'] ?? [] as $ji => $jabPos)
        orangCount['{{ $ui }}_{{ $ji }}'] = {{ count($jabPos['orang'] ?? []) }};
    @endforeach
@endforeach

function inputHtml(name, label, required = true) {
    return `<div class="flex flex-col gap-1">
        <label class="text-sm font-medium text-gray-700">${label}${required ? ' <span class="text-red-500">*</span>' : ''}</label>
        <input type="text" name="${name}" ${required ? 'required' : ''}
            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>`;
}

function addJabatan(ui) {
    if (!jabatanCount[ui]) jabatanCount[ui] = 0;
    const ji = jabatanCount[ui]++;
    orangCount[`${ui}_${ji}`] = 0;
    const container = document.getElementById(`jabatan-list-${ui}`);
    const div = document.createElement('div');
    div.className = 'border border-gray-100 rounded-lg p-3 jabatan-pos-row';
    div.innerHTML = `
        <div class="flex items-end gap-2 mb-2">
            <div class="flex-1">
                ${inputHtml(`struktur_unit[${ui}][jabatan_list][${ji}][jabatan]`, 'Nama Jabatan')}
            </div>
            <button type="button" onclick="removeRow(this)"
                class="mb-1 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus Jabatan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="space-y-1 ml-3 border-l border-gray-200 pl-3" id="orang-${ui}-${ji}"></div>
        <button type="button" onclick="addOrang(${ui}, ${ji})"
            class="mt-1 ml-3 text-xs text-blue-400 hover:text-blue-600 font-medium">+ Tambah Orang</button>`;
    container.appendChild(div);
}

function addOrang(ui, ji) {
    const key = `${ui}_${ji}`;
    if (!orangCount[key]) orangCount[key] = 0;
    const oi = orangCount[key]++;
    const container = document.getElementById(`orang-${ui}-${ji}`);
    const div = document.createElement('div');
    div.className = 'flex items-end gap-2 orang-row';
    div.innerHTML = `
        <div class="flex-1">
            ${inputHtml(`struktur_unit[${ui}][jabatan_list][${ji}][orang][${oi}]`, 'Nama')}
        </div>
        <button type="button" onclick="removeRow(this)"
            class="mb-1 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus Orang">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>`;
    container.appendChild(div);
}

let unitCount = {{ count(json_decode($sections['struktur_unit'] ?? '[]', true) ?: []) }};
function addUnit() {
    const ui = unitCount++;
    anggotaCount[ui] = 0;
    const container = document.getElementById('struktur-units');
    const div = document.createElement('div');
    div.className = 'border border-gray-200 rounded-lg p-4 unit-row';
    div.innerHTML = `
        <div class="flex items-start gap-2 mb-3">
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-3">
                ${inputHtml(`struktur_unit[${ui}][jabatan]`, 'Jabatan Unit', true)}
                ${inputHtml(`struktur_unit[${ui}][nama]`, 'Nama Kepala Unit (opsional)', false)}
            </div>
            <button type="button" onclick="removeRow(this)"
                class="mt-6 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition-colors shrink-0" title="Hapus Unit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="ml-4 border-l-2 border-blue-100 pl-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-2">Jabatan</p>
            <div class="space-y-3" id="jabatan-list-${ui}"></div>
            <button type="button" onclick="addJabatan(${ui})"
                class="mt-2 text-xs text-blue-500 hover:text-blue-700 font-medium">+ Tambah Jabatan</button>
        </div>`;
    container.appendChild(div);
}
</script>
@endsection
