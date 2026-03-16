<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\ProfileSection;
use App\Models\PublicDocument;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicController extends Controller
{
    public function home()
    {
        return view('public.home', [
            'services'       => Service::active()->take(6)->get(),
            'latestArticles' => Article::published()->take(3)->get(),
        ]);
    }

    public function profileSejarah()
    {
        $sections = ProfileSection::pluck('value', 'key');
        return view('public.profile-sejarah', compact('sections'));
    }

    public function profileStruktur()
    {
        $sections = ProfileSection::pluck('value', 'key');
        return view('public.profile-struktur', compact('sections'));
    }

    public function profileTugas()
    {
        $sections = ProfileSection::pluck('value', 'key');
        return view('public.profile-tugas', compact('sections'));
    }

    public function services()
    {
        return view('public.services', [
            'services' => Service::active()->get(),
        ]);
    }

    public function documents(Request $request)
    {
        $query = PublicDocument::active();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }

        return view('public.documents', [
            'documents'  => $query->paginate(15)->withQueryString(),
            'categories' => PublicDocument::active()->distinct()->pluck('category'),
            'years'      => PublicDocument::active()->distinct()->orderByDesc('year')->pluck('year'),
        ]);
    }

    public function news(Request $request)
    {
        $query = Article::published();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        return view('public.news', [
            'articles'   => $query->paginate(9)->withQueryString(),
            'categories' => Article::published()->distinct()->pluck('category'),
        ]);
    }

    public function newsDetail(Article $article)
    {
        abort_unless($article->is_published, 404);
        $article->load('user');

        $related = Article::published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->take(5)->get();

        if ($related->count() < 5) {
            $extraIds = $related->pluck('id')->push($article->id);
            $extra = Article::published()
                ->whereNotIn('id', $extraIds)
                ->take(5 - $related->count())->get();
            $related = $related->concat($extra);
        }

        return view('public.news-detail', [
            'article' => $article,
            'related' => $related,
        ]);
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function contactStore(StoreContactMessageRequest $request)
    {
        ContactMessage::create($request->validated());

        return back()->with('success', 'Pesan Anda berhasil dikirim. Kami akan segera menghubungi Anda.');
    }

    public function documentDownload(PublicDocument $document)
    {
        abort_unless($document->is_active, 404);

        $fileName = $document->title . '.' . strtolower($document->file_type);

        return Storage::disk('public')->download($document->file_path, $fileName);
    }

    public function documentView(PublicDocument $document)
    {
        abort_unless($document->is_active, 404);

        return Storage::disk('public')->response($document->file_path);
    }
}
