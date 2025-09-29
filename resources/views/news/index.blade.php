<x-app-layout>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if($featuredPost)
            <section class="mb-12">
                <a href="{{ route('news.show', $featuredPost) }}" class="block group">
                    <div class="relative bg-gray-800 rounded-lg shadow-xl overflow-hidden">
                        <img src="{{ $featuredPost->getFirstMediaUrl('featured', 'page-banner') }}" class="w-full h-96 object-cover opacity-50 group-hover:opacity-75 transition-opacity duration-300">
                        <div class="absolute bottom-0 left-0 p-8">
                            <span class="px-3 py-1 bg-accent text-secondary-dark text-sm font-semibold rounded-full">{{ $featuredPost->category->name }}</span>
                            <h1 class="mt-4 text-3xl md:text-4xl font-bold font-serif text-white group-hover:text-gray-200">
                                {{ $featuredPost->title }}
                            </h1>
                        </div>
                    </div>
                </a>
            </section>
            @endif

            <section class="mb-12">
                <h2 class="text-3xl font-bold font-serif mb-6">Latest News</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($latestPosts as $post)
                    <a href="{{ route('news.show', $post) }}" class="block group bg-white rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300">
                        <img src="{{ $post->getFirstMediaUrl('featured', 'card-banner') }}" class="w-full h-48 object-cover rounded-t-lg">
                        <div class="p-6">
                            <p class="text-sm text-indigo-600 font-semibold">{{ $post->category->name }}</p>
                            <h3 class="mt-2 text-xl font-bold font-serif">{{ $post->title }}</h3>
                        </div>
                    </a>
                    @endforeach
                </div>
            </section>

            @foreach($categoriesWithPosts as $category)
            <section class="mb-12">
                <h2 class="text-3xl font-bold font-serif mb-6 border-t pt-8">{{ $category->name }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    @foreach($category->posts as $post)
                    <a href="{{ route('news.show', $post) }}" class="block group">
                        <img src="{{ $post->getFirstMediaUrl('featured', 'card-banner') }}" class="w-full h-40 object-cover rounded-lg shadow-md">
                        <h3 class="mt-3 text-base font-bold group-hover:text-primary">{{ $post->title }}</h3>
                    </a>
                    @endforeach
                </div>
            </section>
            @endforeach

        </div>
    </div>
</x-app-layout>