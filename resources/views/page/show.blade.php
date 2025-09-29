<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm-px-6 lg-px-8">
            <div class="bg-white overflow-hidden shadow-sm sm-rounded-lg">
                <div class="p-6 md:p-12 text-gray-900">
                    <h1 class="text-4xl font-bold font-heading mb-4">{{ $page->title }}</h1>

                    <div class="prose max-w-none">
                        @php
                        // Ambil konten untuk locale yang sedang aktif
                        $content = $page->getTranslation('content', app()->getLocale());
                        @endphp

                        {{-- Cek apakah kontennya adalah array (dari Page Builder) atau string biasa --}}
                        @if(is_array($content))
                        {{-- Loop melalui setiap blok dari Page Builder --}}
                        @foreach($content as $block)
                        @php
                        // Tentukan path view berdasarkan template_slug
                        $viewPath = 'page.blocks.' . ($block['template_slug'] ?? 'default');
                        @endphp

                        {{-- Cek apakah file view untuk blok ini ada --}}
                        @if(view()->exists($viewPath))
                        {{-- Jika ada, render view tersebut sambil mengirimkan datanya --}}
                        @include($viewPath, ['data' => $block['data']])
                        @else
                        {{-- Jika file view tidak ditemukan, tampilkan pesan peringatan --}}
                        <div class="my-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                            <strong>Peringatan:</strong> File view <strong>{{ $viewPath }}.blade.php</strong> tidak ditemukan.
                        </div>
                        @endif
                        @endforeach
                        @else
                        {{-- Jika konten adalah string biasa, cetak langsung --}}
                        {!! $content !!}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>