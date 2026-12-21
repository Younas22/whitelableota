<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    /** Basic SEO block shared by the public pages. */
    private function seo(string $title, string $description = '', string $path = ''): array
    {
        $url = url($path);
        return [
            'title'       => $title,
            'description' => $description,
            'keywords'    => '',
            'image'       => asset('public/assets/images/favicon.png'),
            'url'         => $url,
            'canonical'   => $url,
        ];
    }

    public function home()
    {
        $seo = $this->seo(
            'White Label OTA & Travel Booking Platform | WhiteLabelOTA',
            'Launch a branded travel booking website with flights, hotels, tours, Umrah and visa modules, B2B agent portal, supplier APIs and full source code.'
        );

        $site = config('whitelabel');

        $schema = [
            'organization' => [
                '@context' => 'https://schema.org',
                '@type'    => 'Organization',
                'name'     => config('app.name'),
                'url'      => url('/'),
            ],
            'faq' => [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => array_map(fn ($f) => [
                    '@type' => 'Question',
                    'name'  => $f['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                ], $site['faqs']),
            ],
        ];

        $posts = BlogPost::with('category')
            ->where('status', 'published')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('pages.home', compact('seo', 'schema', 'site', 'posts'));
    }

    public function contact()
    {
        $seo = $this->seo('Contact WhiteLabelOTA | Get a Travel Platform Quote or Demo', 'Contact WhiteLabelOTA for a quote or live demo of our white label travel booking platform with flights, hotels, Umrah, B2B portal and full source code.', 'contact');
        $schema = [];
        return view('pages.contact', compact('seo', 'schema'));
    }

    public function blog(Request $request)
    {
        $seo = $this->seo('Travel Technology Blog & OTA Guides | WhiteLabelOTA', 'Guides on starting an online travel agency, white label travel platforms, GDS, NDC and hotel APIs, B2B portals, Umrah software and travel marketing.', 'blogs');
        $schema = [];

        // Get featured post (most recent or manually featured)
        $featuredPost = BlogPost::with(['category', 'author'])
                              ->where('status', 'published')
                              ->where('is_featured', true)
                              ->latest('published_at')
                              ->first();

        if (!$featuredPost) {
            $featuredPost = BlogPost::with(['category', 'author'])
                                  ->where('status', 'published')
                                  ->latest('published_at')
                                  ->first();
        }

        // While filtering or searching, show every match in the grid (no separate featured slot)
        $filtering = ($request->filled('category') && $request->category !== 'all') || $request->filled('search');
        if ($filtering) {
            $featuredPost = null;
        }

        // Get initial blog posts (excluding featured post)
        $query = BlogPost::with(['category', 'author'])
                        ->where('status', 'published');

        if ($featuredPost) {
            $query->where('id', '!=', $featuredPost->id);
        }

        // Apply filters
        if ($request->has('category') && $request->category !== 'all') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $blogs = $query->latest('published_at')->paginate(9);
        
        // Get all active categories that have blog posts
        $categories = BlogCategory::has('posts')
                            ->whereHas('posts', function($query) {
                                $query->where('status', 'published');
                            })
                            ->withCount(['posts' => function($query) {
                                $query->where('status', 'published');
                            }])
                            ->orderBy('blog_categories.id')
                            ->get()
                            // one entry per category, even if a join somewhere repeats rows
                            ->unique('id')
                            ->values();

        // Get blog stats
        $stats = [
            'total_posts' => BlogPost::where('status', 'published')->count(),
            'total_views' => BlogPost::where('status', 'published')->sum('views_count'),
            'total_categories' => $categories->count()
        ];
        
        return view('pages.blog', compact('blogs', 'categories', 'featuredPost', 'stats', 'seo','schema'));
    }


    public function loadMore(Request $request)
    {
        $page = $request->get('page', 1);
        
        $query = BlogPost::with(['category', 'author'])
                        ->where('status', 'published');

        // Exclude featured post from load more results
        if ($request->has('exclude_featured') && $request->exclude_featured) {
            $featuredPost = BlogPost::where('status', 'published')
                                  ->where('is_featured', true)
                                  ->latest('published_at')
                                  ->first();
            
            if (!$featuredPost) {
                $featuredPost = BlogPost::where('status', 'published')
                                      ->latest('published_at')
                                      ->first();
            }
            
            if ($featuredPost) {
                $query->where('id', '!=', $featuredPost->id);
            }
        }

        // Apply filters
        if ($request->has('category') && $request->category !== 'all') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $blogs = $query->latest('published_at')->paginate(9, ['*'], 'page', $page);

        if ($request->ajax()) {
            $html = view('common.blog-cards', compact('blogs'))->render();
            
            return response()->json([
                'html' => $html,
                'has_more' => $blogs->hasMorePages(),
                'next_page' => $blogs->currentPage() + 1
            ]);
        }

        return redirect()->route('blog');
    }


    public function blogdetail($slug)
{
    // Only approved, top-level comments are shown publicly
    $post = BlogPost::with(['category', 'author', 'tags', 'comments' => fn ($q) => $q->approved()->topLevel()->with('user')->latest()])
                   ->where('slug', $slug)
                   ->where('status', 'published')
                   ->firstOrFail();

    // Increment views
    $post->incrementViews();

    // Related posts: same category first, topped up with the latest articles
    $relatedPosts = BlogPost::with(['category', 'author'])
                          ->where('status', 'published')
                          ->where('id', '!=', $post->id)
                          ->where('category_id', $post->category_id)
                          ->latest('published_at')
                          ->limit(3)
                          ->get();
    if ($relatedPosts->count() < 3) {
        $relatedPosts = $relatedPosts->concat(
            BlogPost::with(['category', 'author'])
                ->where('status', 'published')
                ->whereNotIn('id', $relatedPosts->pluck('id')->push($post->id))
                ->latest('published_at')
                ->limit(3 - $relatedPosts->count())
                ->get()
        );
    }


                          // SEO metadata
    $seo = [
        'title' => $post->seo_title ?: $post->title,
        'description' => $post->meta_description ?: $post->excerpt,
        'keywords' => $post->tags->pluck('name')->implode(', '),
        'image' => $post->featured_image ? asset('public/' . $post->featured_image) : asset('public/assets/images/favicon.png'),
        'url' => url($slug),
        'canonical' => url($slug),
    ];

    // Only the schema added via admin/content/blog/{post}/edit is shown.
    $schema = !empty($post->schema) ? ['custom' => $post->schema] : [];

    return view('pages.blogdetails', compact('post', 'relatedPosts', 'seo', 'schema'));
}
}
