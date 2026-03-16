@extends('admin.layout')
@section('page-title', 'Edit Berita')

@section('content')
<div class="max-w-4xl">
    <x-card>
        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <x-form-input name="title" label="Judul Berita" :value="$article->title" :required="true" />
            <x-form-input name="slug" label="Slug URL" :value="$article->slug" />
            <x-form-input name="category" label="Kategori" :value="$article->category" :required="true" />

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Isi Berita <span class="text-red-500">*</span></label>
                <textarea name="content" id="wysiwyg-content" class="tinymce-editor">{{ old('content', $article->content) }}</textarea>
                @error('content') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Gambar Baru <span class="text-gray-400 text-xs">(kosongkan jika tidak diganti)</span></label>
                @if($article->image)
                    <img src="{{ Storage::url($article->image) }}" alt="" class="h-24 w-auto rounded mb-1 object-cover">
                @endif
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="text-sm text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded file:border-0 file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                @error('image') <p class="text-xs text-red-500">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-1">
                <label class="text-sm font-medium text-gray-700">Status</label>
                <label class="flex items-center gap-2 mt-2 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1"
                           {{ $article->is_published ? 'checked' : '' }}
                           class="rounded border-gray-300 text-blue-600">
                    <span class="text-sm text-gray-700">Dipublikasikan</span>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <x-button type="submit">Perbarui</x-button>
                <x-button href="{{ route('admin.articles.index') }}" variant="secondary">Batal</x-button>
            </div>
        </form>
    </x-card>
</div>

@push('styles')
<style>
    .tox-tinymce { border-radius: 0.5rem !important; border-color: #d1d5db !important; }
    .tox .tox-toolbar__primary { background: #f9fafb !important; }
</style>
@endpush

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js"></script>
<script>
    tinymce.init({
        selector: '.tinymce-editor',
        height: 400,
        menubar: false,
        plugins: 'lists link image table code wordcount fullscreen',
        toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist | link image table | code fullscreen',
        content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; font-size: 14px; line-height: 1.6; } img { max-width: 100%; height: auto; display: block; }',
        branding: false,
        promotion: false,
        license_key: 'gpl',
        automatic_uploads: true,
        file_picker_types: 'image',
        images_upload_url: '{{ route('admin.articles.upload-image') }}',
        images_upload_handler: function (blobInfo, progress) {
            return new Promise(function (resolve, reject) {
                const formData = new FormData();
                formData.append('file', blobInfo.blob(), blobInfo.filename());
                formData.append('_token', '{{ csrf_token() }}');
                fetch('{{ route('admin.articles.upload-image') }}', {
                    method: 'POST',
                    body: formData,
                })
                .then(r => r.ok ? r.json() : Promise.reject('HTTP ' + r.status))
                .then(data => data.location ? resolve(data.location) : reject('Upload gagal'))
                .catch(err => reject('Upload gagal: ' + err));
            });
        },
        setup: function (editor) {
            editor.on('NodeChange', function (e) {
                if (e.element.nodeName === 'IMG') {
                    editor.dom.setStyle(e.element, 'width', '100%');
                    editor.dom.setStyle(e.element, 'height', 'auto');
                    editor.dom.removeAttrib(e.element, 'width');
                    editor.dom.removeAttrib(e.element, 'height');
                }
            });
        },
    });
</script>
@endpush
@endsection
