<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePublicDocumentRequest;
use App\Http\Requests\Admin\UpdatePublicDocumentRequest;
use App\Models\PublicDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicDocumentController extends Controller
{
    public function index(Request $request)
    {
        $documents = PublicDocument::query()
            ->when($request->search, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->when($request->category, fn ($q, $c) => $q->where('category', $c))
            ->when($request->year, fn ($q, $y) => $q->where('year', $y))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.documents.index', compact('documents'));
    }

    public function create()
    {
        return view('admin.documents.create');
    }

    public function store(StorePublicDocumentRequest $request)
    {
        $file = $request->file('file');
        $path = $file->store('documents', 'public');

        PublicDocument::create([
            'title'     => $request->title,
            'category'  => $request->category,
            'file_path' => $path,
            'file_type' => strtoupper($file->guessExtension() ?? $file->getClientOriginalExtension()),
            'file_size' => $file->getSize(),
            'year'      => $request->year,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil diunggah.');
    }

    public function edit(PublicDocument $document)
    {
        return view('admin.documents.edit', compact('document'));
    }

    public function update(UpdatePublicDocumentRequest $request, PublicDocument $document)
    {
        $data = [
            'title'     => $request->title,
            'category'  => $request->category,
            'year'      => $request->year,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($document->file_path);
            $file = $request->file('file');
            $data['file_path'] = $file->store('documents', 'public');
            $data['file_type'] = strtoupper($file->guessExtension() ?? $file->getClientOriginalExtension());
            $data['file_size'] = $file->getSize();
        }

        $document->update($data);

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(PublicDocument $document)
    {
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('admin.documents.index')
            ->with('success', 'Dokumen berhasil dihapus.');
    }
}
