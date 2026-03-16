<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\PublicDocument;
use App\Models\Service;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'services'  => Service::count(),
                'articles'  => Article::count(),
                'documents' => PublicDocument::count(),
                'unread'    => ContactMessage::unread()->count(),
                'users'     => User::count(),
            ],
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
            'latestArticles' => Article::latest()->take(5)->get(),
        ]);
    }
}
