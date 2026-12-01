<footer style="border-top:1px solid #e5e7eb;margin-top:48px;">
    <div style="max-width:1200px;margin:0 auto;padding:24px 20px;display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;color:#6b7280;font-size:.9rem;">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
        <span style="display:flex;gap:18px;">
            <a href="{{ route('blog') }}" style="color:#6b7280;text-decoration:none;">Blog</a>
            <a href="{{ route('contact') }}" style="color:#6b7280;text-decoration:none;">Contact</a>
        </span>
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