@foreach($blogs as $blog)
<article class="blog-card bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100" data-category="{{ $blog->category->slug ?? 'general' }}">
                    <div class="relative">
                        <img src="{{ asset('public/' . $blog->featured_image) }}" 
                             alt="{{ $blog->title }}" class="w-full h-48 object-cover">
                        <div class="category-badge bg-blue-600 text-white px-3 py-1 rounded-full text-xs font-bold">
                            {{ $blog->category->name ?? 'General' }}
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="blog-meta flex items-center text-gray-500 mb-2 text-xs flex-wrap gap-2">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $blog->published_at->format('F d, Y') }}</span>
                            <span>•</span>
                            <i class="fas fa-clock"></i>
                            <span>{{ $blog->read_time ?? '5' }} min</span>
                            <span>•</span>
                            <i class="fas fa-eye"></i>
                            <span>{{ $blog->views_count ?? 0 }}</span>
                        </div>
                        <h2 class="text-sm font-bold text-blue-900 mb-3 hover:text-blue-600 transition-colors">
                            <a href="{{ '/' . $blog->slug }}">{{ $blog->title }}</a>
                        </h2>
                        <p class="text-gray-700 blog-excerpt mb-4 text-xs">
                            {{ $blog->excerpt }}
                        </p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="{{ asset('public/assets/images/team/ali-hasan-seo.png') }}"
                                     alt="{{ $blog->author->full_name ?? 'Author' }}" class="w-8 h-8 rounded-full mr-2">
                                <div>
                                    <div class="font-semibold text-blue-900 text-xs">{{ $blog->author->full_name ?? 'Travelbookingpanel Team' }}</div>
                                    <div class="text-xs text-gray-500">{{ $blog->author->title ?? 'Content Writer' }}</div>
                                </div>
                            </div>
                            <a href="{{ '/' . $blog->slug }}" class="text-blue-600 hover:text-blue-800 font-semibold flex items-center transition-all hover:translate-x-1 text-xs">
                                More <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
@endforeach