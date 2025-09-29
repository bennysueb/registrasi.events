@props(['recentPosts', 'categories', 'recommendedPosts'])

<div class="space-y-8">
    {{-- Recent Posts --}}
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-xl font-bold font-serif mb-4 border-b pb-2">Recent Posts</h3>
        <div class="space-y-4">
            @forelse($recentPosts as $rPost)
            <a href="{{ route('news.show', $rPost) }}" class="flex items-center group">
                <img src="{{ $rPost->getFirstMediaUrl('featured', 'thumb') ?: 'https://via.placeholder.com/60x60' }}" alt="{{ $rPost->title }}" class="w-16 h-16 object-cover rounded-md flex-shrink-0">
                <div class="ml-3">
                    <p class="text-sm font-semibold group-hover:text-indigo-600">{{ Str::limit($rPost->title, 40) }}</p>
                    <p class="text-xs text-gray-500">{{ $rPost->published_at->format('M d, Y') }}</p>
                </div>
            </a>
            @empty
            <p class="text-sm text-gray-500">No recent posts.</p>
            @endforelse
        </div>
    </div>

    {{-- Categories --}}
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-xl font-bold font-serif mb-4 border-b pb-2">Categories</h3>
        <ul class="space-y-2">
            @forelse($categories as $category)
            <li>
                <a href="{{ route('news.index', ['category' => $category->slug]) }}" class="flex justify-between items-center text-gray-700 hover:text-indigo-600">
                    <span>{{ $category->name }}</span>
                    <span class="text-xs px-2 py-0.5 bg-gray-100 rounded-full">{{ $category->posts_count }}</span>
                </a>
            </li>
            @empty
            <p class="text-sm text-gray-500">No categories.</p>
            @endforelse
        </ul>
    </div>

    {{-- Recommended Posts --}}
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-xl font-bold font-serif mb-4 border-b pb-2">Recommended Posts</h3>
        <div class="space-y-4">
            @forelse($recommendedPosts as $recPost)
            <a href="{{ route('news.show', $recPost) }}" class="block group">
                <img src="{{ $recPost->getFirstMediaUrl('featured', 'card-banner') ?: 'https://via.placeholder.com/300x200' }}" alt="{{ $recPost->title }}" class="w-full h-32 object-cover rounded-md">
                <p class="mt-2 text-sm font-semibold group-hover:text-indigo-600">{{ Str::limit($recPost->title, 50) }}</p>
            </a>
            @empty
            <p class="text-sm text-gray-500">No recommended posts.</p>
            @endforelse
        </div>
    </div>

    {{-- Social Media Share --}}
    <div class="p-6 bg-white rounded-lg shadow-md">
        <h3 class="text-xl font-bold font-serif mb-4 border-b pb-2">Share This</h3>
        <div class="flex space-x-2">
            <a href="#" class="flex-1 bg-blue-600 text-white flex items-center justify-center p-3 rounded-md hover:bg-blue-700">
                <i class="fab fa-facebook-f mr-2"></i> Facebook
            </a>
            <a href="#" class="flex-1 bg-blue-400 text-white flex items-center justify-center p-3 rounded-md hover:bg-blue-500">
                <i class="fab fa-twitter mr-2"></i> Twitter
            </a>
        </div>
    </div>

    {{-- Newsletter (jika ada) --}}
    <div class="p-6 bg-white rounded-lg shadow-md text-center">
        <h3 class="text-xl font-bold font-serif mb-4">Subscribe for Updates</h3>
        <p class="text-gray-600 mb-4">Don't miss out on the latest news and insights.</p>
        <form>
            <input type="email" placeholder="Your email address" class="w-full px-4 py-2 border rounded-md mb-2">
            <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Subscribe</button>
        </form>
    </div>
</div>