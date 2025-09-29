<x-app-layout>
    <div class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-8">

            {{-- Kolom Kiri: Konten Utama Berita --}}
            <div class="w-full lg:w-2/3">
                <article class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 md:p-10">
                        {{-- KATEGORI --}}
                        @if($post->category)
                        <a href="{{ route('news.index', ['category' => $post->category->slug]) }}" class="text-base font-semibold text-indigo-600 uppercase tracking-wide hover:text-indigo-800">{{ $post->category->name }}</a>
                        @endif

                        {{-- JUDUL --}}
                        <h1 class="mt-2 text-3xl md:text-4xl font-extrabold font-serif text-gray-900">
                            {{ $post->title }}
                        </h1>

                        {{-- META INFO: PENULIS & TANGGAL --}}
                        <div class="mt-4 flex items-center text-sm text-gray-500">
                            <span>By {{ $post->author->name ?? 'Staff' }}</span>
                            <span class="mx-2">&bull;</span>
                            <span>{{ $post->published_at->format('F d, Y') }}</span>
                        </div>

                        {{-- GAMBAR UNGGULAN --}}
                        @if($post->hasMedia('featured'))
                        <figure class="mt-6 mb-8">
                            <img src="{{ $post->getFirstMediaUrl('featured') }}" alt="{{ $post->title }}" class="w-full h-auto object-cover rounded-lg shadow-md">
                            {{-- Jika ada caption/deskripsi gambar, bisa ditambahkan di sini --}}
                            {{-- <figcaption class="mt-2 text-sm text-gray-600 text-center">{{ $post->image_caption }}</figcaption> --}}
                        </figure>
                        @endif

                        {{-- TOMBOL SHARE SOSIAL MEDIA (di bawah gambar/sebelum konten) --}}
                        <div class="flex space-x-3 mb-8">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 flex items-center text-sm"><i class="fab fa-facebook-f mr-2"></i> Share</a>
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($post->title) }}" target="_blank" class="px-4 py-2 bg-blue-400 text-white rounded-md hover:bg-blue-500 flex items-center text-sm"><i class="fab fa-twitter mr-2"></i> Tweet</a>
                            <a href="whatsapp://send?text={{ urlencode($post->title . ' ' . url()->current()) }}" data-action="share/whatsapp/share" target="_blank" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 flex items-center text-sm"><i class="fab fa-whatsapp mr-2"></i> WhatsApp</a>
                        </div>

                        {{-- KONTEN DINAMIS BERDASARKAN TIPE --}}
                        <div class="mt-8 prose max-w-none text-gray-800 leading-relaxed text-lg">
                            @if($post->type === 'article')
                            {!! $post->content !!}
                            {{-- Info Sumber Berita --}}
                            @if($post->source_url)
                            <div class="mt-8 pt-4 border-t text-sm text-gray-500">
                                Source: <a href="{{ $post->source_url }}" target="_blank" class="text-indigo-600 hover:underline">{{ $post->source_name ?? $post->source_url }}</a>
                            </div>
                            @endif
                            @elseif($post->type === 'video')
                            <div class="aspect-w-16 aspect-h-9 w-full">
                                @php
                                $embedUrl = '';
                                if (Str::contains($post->media_url, 'youtube.com') || Str::contains($post->media_url, 'youtu.be')) {
                                $videoId = '';
                                parse_str( parse_url( $post->media_url, PHP_URL_QUERY ), $params );
                                if (isset($params['v'])) {
                                $videoId = $params['v'];
                                } else if (Str::contains($post->media_url, 'youtu.be')) {
                                $videoId = Str::after($post->media_url, 'youtu.be/');
                                }
                                $embedUrl = "https://www.youtube.com/embed/{$videoId}";
                                } elseif (Str::contains($post->media_url, 'vimeo.com')) {
                                $videoId = Str::afterLast($post->media_url, '/');
                                $embedUrl = "https://player.vimeo.com/video/{$videoId}";
                                }
                                @endphp
                                @if($embedUrl)
                                <iframe src="{{ $embedUrl }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                @else
                                <p class="text-red-500">Could not embed video from URL: {{ $post->media_url }}</p>
                                @endif
                            </div>
                            <div class="mt-6">
                                {!! $post->content !!} {{-- Menampilkan deskripsi video jika ada --}}
                            </div>
                            @elseif($post->type === 'audio')
                            <audio controls class="w-full">
                                <source src="{{ $post->media_url }}" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                            <div class="mt-6">
                                {!! $post->content !!} {{-- Menampilkan deskripsi audio jika ada --}}
                            </div>
                            @endif
                        </div>

                        {{-- FORM KOMENTAR --}}
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <h3 class="text-2xl font-bold font-serif mb-6">Leave a Comment</h3>
                            <form class="space-y-4">
                                <div>
                                    <label for="comment_name" class="sr-only">Name</label>
                                    <input type="text" id="comment_name" placeholder="Your Name" class="w-full px-4 py-2 border rounded-md">
                                </div>
                                <div>
                                    <label for="comment_email" class="sr-only">Email</label>
                                    <input type="email" id="comment_email" placeholder="Your Email" class="w-full px-4 py-2 border rounded-md">
                                </div>
                                <div>
                                    <label for="comment_message" class="sr-only">Comment</label>
                                    <textarea id="comment_message" rows="5" placeholder="Your Comment" class="w-full px-4 py-2 border rounded-md"></textarea>
                                </div>
                                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">Post Comment</button>
                            </form>
                        </div>

                        {{-- YOU MAY ALSO LIKE (Related Posts) --}}
                        @if($relatedPosts->isNotEmpty())
                        <div class="mt-12 pt-8 border-t border-gray-200">
                            <h3 class="text-2xl font-bold font-serif mb-6">You May Also Like</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @foreach($relatedPosts as $rPost)
                                <a href="{{ route('news.show', $rPost) }}" class="block group bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-300">
                                    <img src="{{ $rPost->getFirstMediaUrl('featured', 'thumb') ?: 'https://via.placeholder.com/200x120' }}" alt="{{ $rPost->title }}" class="w-full h-32 object-cover rounded-t-lg">
                                    <div class="p-4">
                                        <p class="text-sm font-semibold group-hover:text-indigo-600">{{ Str::limit($rPost->title, 60) }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $rPost->published_at->format('M d, Y') }}</p>
                                    </div>
                                </a>
                                @endforeach
                            </div>
                        </div>
                        @endif
                    </div>
                </article>
            </div>

            {{-- Kolom Kanan: Sidebar --}}
            <div class="w-full lg:w-1/3">
                <x-news-sidebar :recentPosts="$recentPosts" :categories="$categories" :recommendedPosts="$recommendedPosts" />
            </div>

        </div>
    </div>
</x-app-layout>