<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Contact;

/**
 * Admin dashboard: blog and contact-form figures.
 */
class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'messages'  => Contact::count(),
            'new'       => Contact::where('status', 'new')->count(),
            'posts'     => BlogPost::count(),
            'published' => BlogPost::where('status', 'published')->count(),
            'categories'=> BlogCategory::count(),
            'views'     => (int) BlogPost::sum('views_count'),
        ];

        $recentContacts = Contact::latest()->limit(8)->get();
        $recentPosts    = BlogPost::with('category')->latest()->limit(8)->get();

        return view('admin.dashboard.index', compact('kpis', 'recentContacts', 'recentPosts'));
    }
}
