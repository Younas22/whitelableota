@php
    $fHome = route('home');
    $social = collect([
        'LinkedIn'  => [\App\Models\Setting::getValue('linkedin_url', 'social'),  'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9.75h4v11H3v-11Zm6.5 0h3.8v1.5h.06c.53-1 1.83-2.06 3.77-2.06 4.03 0 4.77 2.65 4.77 6.1v5.46h-4v-4.84c0-1.16-.02-2.64-1.6-2.64-1.62 0-1.86 1.26-1.86 2.56v4.92h-4v-11Z'],
        'Facebook'  => [\App\Models\Setting::getValue('facebook_url', 'social'),  'M14 8.5V6.6c0-.85.2-1.3 1.53-1.3H17.5V2h-2.86C11.24 2 10 3.68 10 6.5v2H7.5v3.3H10V22h4V11.8h2.92l.39-3.3H14Z'],
        'X'         => [\App\Models\Setting::getValue('twitter_url', 'social'),   'M17.53 3H20.6l-6.7 7.66L21.8 21h-6.18l-4.84-6.33L5.24 21H2.17l7.17-8.2L1.76 3h6.33l4.38 5.79L17.53 3Zm-1.08 16.18h1.7L7.18 4.73H5.36l11.09 14.45Z'],
        'Instagram' => [\App\Models\Setting::getValue('instagram_url', 'social'), 'M12 7.3a4.7 4.7 0 1 0 0 9.4 4.7 4.7 0 0 0 0-9.4Zm0 7.75a3.05 3.05 0 1 1 0-6.1 3.05 3.05 0 0 1 0 6.1Zm6-7.94a1.1 1.1 0 1 1-2.2 0 1.1 1.1 0 0 1 2.2 0ZM21.9 8.2c-.06-1.5-.4-2.83-1.5-3.92C19.3 3.2 17.98 2.85 16.47 2.78 14.92 2.7 9.08 2.7 7.53 2.78 6.03 2.85 4.7 3.2 3.6 4.28 2.5 5.37 2.17 6.7 2.1 8.2c-.09 1.56-.09 6.04 0 7.6.06 1.5.4 2.83 1.5 3.92 1.1 1.09 2.42 1.43 3.93 1.5 1.55.09 6.2.09 7.75 0 1.5-.07 2.83-.41 3.92-1.5 1.1-1.09 1.44-2.42 1.5-3.92.09-1.56.09-6.03 0-7.6Z'],
        'YouTube'   => [\App\Models\Setting::getValue('youtube_url', 'social'),   'M23 7.2a3 3 0 0 0-2.1-2.1C19 4.6 12 4.6 12 4.6s-7 0-8.9.5A3 3 0 0 0 1 7.2 31 31 0 0 0 .5 12a31 31 0 0 0 .5 4.8 3 3 0 0 0 2.1 2.1c1.9.5 8.9.5 8.9.5s7 0 8.9-.5a3 3 0 0 0 2.1-2.1 31 31 0 0 0 .5-4.8 31 31 0 0 0-.5-4.8ZM9.75 15.02V8.98L15.5 12l-5.75 3.02Z'],
    ])->filter(fn ($v) => !empty($v[0]));
    $contactEmail = \App\Models\Setting::getValue('contact_email', 'contact');

    $cols = [
        'Platform' => [
            ['Flight Booking Engine', $fHome . '#platform'], ['Hotel Booking Engine', $fHome . '#platform'],
            ['Tours & Umrah', $fHome . '#platform'], ['Visa Processing', $fHome . '#platform'], ['Mobile App', $fHome . '#mobile'],
        ],
        'Solutions' => [
            ['Customer Website', $fHome . '#solutions'], ['Admin Panel', $fHome . '#solutions'],
            ['Agent Panel (B2B)', $fHome . '#solutions'], ['Customer Panel', $fHome . '#solutions'], ['Integrations', $fHome . '#integrations'],
        ],
        'Resources' => [
            ['Pricing', $fHome . '#pricing'], ['Compare Packages', $fHome . '#compare'], ['Blog', route('blog')],
            ['How It Works', $fHome . '#how-it-works'], ['FAQ', $fHome . '#faq'],
        ],
        'Company' => [
            ['About Us', $fHome . '#about'], ['Contact', route('contact')], ['Book a Consultation', $fHome . '#consultation'],
        ],
    ];
@endphp
<footer class="bg-ink text-white" aria-label="Site footer">
    <div class="mx-auto max-w-7xl px-5 pt-16 pb-10 lg:px-8 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-4">
                <a href="{{ $fHome }}" aria-label="{{ config('app.name') }} home" class="inline-block rounded-2xl bg-white px-4 py-2.5">@include('common.partials.logo-image')</a>
                <p class="mt-5 max-w-sm text-[0.95rem] leading-relaxed text-white/60">
                    White-label travel booking technology for travel agencies, tour operators and travel entrepreneurs.
                    Your brand, your business, your platform — with full source code ownership.
                </p>
                @if($contactEmail)
                <a href="mailto:{{ $contactEmail }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-brand">
                    <i data-lucide="mail" class="size-4 text-brand"></i>{{ $contactEmail }}
                </a>
                @endif
                @if($social->isNotEmpty())
                <div class="mt-6 flex gap-2.5">
                    @foreach($social as $name => [$url, $path])
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $name }}"
                       class="grid size-10 place-items-center rounded-xl border border-white/15 text-white/70 transition hover:-translate-y-0.5 hover:border-brand hover:text-brand">
                        <svg viewBox="0 0 24 24" class="size-4 fill-current" aria-hidden="true"><path d="{{ $path }}"/></svg>
                    </a>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="grid grid-cols-2 gap-10 sm:grid-cols-4 lg:col-span-8">
                @foreach($cols as $title => $links)
                <div>
                    <h2 class="font-display text-sm font-bold tracking-wide text-white">{{ $title }}</h2>
                    <ul class="mt-4 space-y-3">
                        @foreach($links as [$label, $href])
                        <li><a href="{{ $href }}" class="text-sm text-white/60 transition hover:text-brand">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
                @endforeach
            </div>
        </div>

        <div class="mt-16 flex flex-col gap-4 border-t border-white/10 pt-8 text-sm text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <p class="flex items-center gap-2"><span class="size-1.5 rounded-full bg-brand" aria-hidden="true"></span> One-time purchase · Full source code · White-label</p>
        </div>
    </div>
</footer>

<!-- Dynamic JavaScript -->
 @if(isset($blogs))
    <script>
        // Configuration
        const blogConfig = {
            currentPage: {{  $blogs->currentPage() }},
            hasMorePages: {{ $blogs->hasMorePages() ? 'true' : 'false' }},
            currentCategory: '{{ request('category', 'all') }}',
            currentSearch: '{{ request('search', '') }}',
            csrfToken: '{{ csrf_token() }}',
            loadMoreUrl: '{{ route("blog.load-more") }}',
            blogUrl: '{{ route("blog") }}'
        };

        // Initialize categories from server data
        const categories = @json($categories);
        
        // Load dynamic categories
        function loadCategories() {
            const categoryFilters = document.getElementById('categoryFilters');
            if (!categoryFilters || categoryFilters.dataset.loaded) return; // build once
            categoryFilters.dataset.loaded = '1';
            const seen = new Set();

            categories.forEach(category => {
                if (seen.has(category.slug)) return; // each category only once
                seen.add(category.slug);
                const button = document.createElement('button');
                button.onclick = () => filterByCategory(category.slug);
                button.className = `category-filter px-6 py-3 rounded-full border-2 border-gray-300 text-gray-700 font-semibold transition-all hover:scale-105 ${blogConfig.currentCategory === category.slug ? 'active' : ''}`;
                button.innerHTML = `${category.name} <span class="text-sm">(${category.posts_count})</span>`;
                categoryFilters.appendChild(button);
            });
        }

        // Enhanced Category Filter Function
        function filterByCategory(category) {
            // Update active state
            document.querySelectorAll('.category-filter').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Show loading
            showLoadingState();
            
            // Update URL and reload
            const url = new URL(window.location);
            if (category === 'all') {
                url.searchParams.delete('category');
            } else {
                url.searchParams.set('category', category);
            }
            url.searchParams.delete('page'); // Reset pagination
            
            // Use AJAX to load filtered results
            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.text())
            .then(html => {
                // Update browser URL
                window.history.pushState({}, '', url.toString());
                
                // Update page content
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newBlogGrid = doc.getElementById('blogGrid');
                const newLoadMoreSection = doc.getElementById('loadMoreSection');
                
                document.getElementById('blogGrid').innerHTML = newBlogGrid.innerHTML;
                if (newLoadMoreSection) {
                    document.getElementById('loadMoreSection').innerHTML = newLoadMoreSection.innerHTML;
                }
                
                hideLoadingState();
                animateNewContent();
            })
            .catch(error => {
                console.error('Error filtering blogs:', error);
                hideLoadingState();
            });
        }

        // Enhanced Search Function with Debouncing
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            clearTimeout(searchTimeout);
            
            if (searchTerm.length === 0) {
                // Clear search and reload
                const url = new URL(window.location);
                url.searchParams.delete('search');
                window.location.href = url.toString();
                return;
            }
            
            if (searchTerm.length < 3) return; // Wait for at least 3 characters
            
            searchTimeout = setTimeout(() => {
                performSearch(searchTerm);
            }, 500); // Debounce for 500ms
        });

        function performSearch(searchTerm) {
            document.getElementById('searchLoader').classList.remove('hidden');
            
            const url = new URL(blogConfig.blogUrl);
            url.searchParams.set('search', searchTerm);
            if (blogConfig.currentCategory !== 'all') {
                url.searchParams.set('category', blogConfig.currentCategory);
            }
            
            fetch(url.toString(), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newBlogGrid = doc.getElementById('blogGrid');
                const newLoadMoreSection = doc.getElementById('loadMoreSection');
                
                document.getElementById('blogGrid').innerHTML = newBlogGrid.innerHTML;
                if (newLoadMoreSection) {
                    document.getElementById('loadMoreSection').innerHTML = newLoadMoreSection.innerHTML;
                } else {
                    document.getElementById('loadMoreSection').style.display = 'none';
                }
                
                // Show no results if empty
                const blogCards = document.querySelectorAll('.blog-card');
                if (blogCards.length === 0) {
                    document.getElementById('noResults').classList.remove('hidden');
                } else {
                    document.getElementById('noResults').classList.add('hidden');
                }
                
                document.getElementById('searchLoader').classList.add('hidden');
                animateNewContent();
            })
            .catch(error => {
                console.error('Search error:', error);
                document.getElementById('searchLoader').classList.add('hidden');
            });
        }

        // Enhanced Load More Function
        function loadMoreBlogs() {
            const loadMoreBtn = event.target;
            const originalText = loadMoreBtn.innerHTML;
            
            // Show loading state
            loadMoreBtn.innerHTML = '<div class="loading-spinner"></div> Loading...';
            loadMoreBtn.disabled = true;
            
            const formData = new FormData();
            formData.append('page', blogConfig.currentPage + 1);
            formData.append('exclude_featured', 'true');
            if (blogConfig.currentCategory !== 'all') {
                formData.append('category', blogConfig.currentCategory);
            }
            if (blogConfig.currentSearch) {
                formData.append('search', blogConfig.currentSearch);
            }
            formData.append('_token', blogConfig.csrfToken);
            
            fetch(blogConfig.loadMoreUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.html) {
                    // Append new content
                    const blogGrid = document.getElementById('blogGrid');
                    const tempDiv = document.createElement('div');
                    tempDiv.innerHTML = data.html;
                    
                    // Add each new card with animation
                    Array.from(tempDiv.children).forEach((card, index) => {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(30px)';
                        blogGrid.appendChild(card);
                        
                        setTimeout(() => {
                            card.style.transition = 'all 0.6s ease';
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, index * 100);
                    });
                    
                    // Update pagination info
                    blogConfig.currentPage = data.next_page - 1;
                    
                    if (data.has_more) {
                        loadMoreBtn.innerHTML = originalText;
                        loadMoreBtn.disabled = false;
                    } else {
                        document.getElementById('loadMoreSection').innerHTML = '<p class="text-gray-600 text-lg">All articles loaded! 🎉</p>';
                    }
                } else {
                    loadMoreBtn.innerHTML = originalText;
                    loadMoreBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Load more error:', error);
                loadMoreBtn.innerHTML = originalText;
                loadMoreBtn.disabled = false;
            });
        }

        // Utility functions
        function showLoadingState() {
            document.getElementById('blogGrid').style.opacity = '0.5';
        }

        function hideLoadingState() {
            document.getElementById('blogGrid').style.opacity = '1';
        }

        function animateNewContent() {
            document.querySelectorAll('.blog-card').forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.6s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadCategories();
            
            // Set initial search value
            if (blogConfig.currentSearch) {
                document.getElementById('searchInput').value = blogConfig.currentSearch;
            }
            
            // Animate initial content
            animateNewContent();
        });

        // Global functions
        window.filterByCategory = filterByCategory;
        window.loadMoreBlogs = loadMoreBlogs;
    </script>
@endif
    
</body>
</html>