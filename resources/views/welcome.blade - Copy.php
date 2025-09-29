<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-g">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="bg-gray-50 text-gray-800">
        <header class="bg-primary shadow-md">
            <livewire:layout.navigation />
        </header>

        <main>
            <section class="bg-white">
                <div class="max-w-7xl mx-auto py-20 px-4 sm:px-6 lg:px-8 text-center">
                    <h1 class="text-5xl md:text-7xl font-extrabold font-heading text-secondary-dark">

                    </h1>
                    <p class="mt-4 max-w-2xl mx-auto text-xl text-gray-500">

                    </p>
                    <div class="mt-8">
                        <a href="{{ route('events.index') }}" class="inline-block bg-accent text-secondary-dark font-bold py-3 px-8 rounded-lg text-lg hover:bg-yellow-400 transition-colors">
                            View All Events
                        </a>
                    </div>
                </div>
            </section>

            @if($featuredEvents->isNotEmpty())
            <section class="py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl font-bold font-heading text-center mb-12">Featured Events</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($featuredEvents as $event)
                        <div class="bg-white overflow-hidden shadow-lg rounded-lg flex flex-col hover:scale-105 transition-transform duration-300">
                            @if($event->hasMedia())
                            <img src="{{ $event->getFirstMediaUrl('default', 'card-banner') }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">
                            @else
                            <div class="w-full h-48 bg-primary"></div>
                            @endif

                            <div class="p-6 flex-grow">
                                <div class="flex justify-between items-center mb-2">
                                    <p class="text-sm text-gray-500 font-semibold">{{ $event->start_date->format('d M Y') }}</p>

                                    {{-- ===== BARU: Label Tipe Event ===== --}}
                                    <div>
                                        @if($event->type === 'online')
                                        <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Online</span>
                                        @elseif($event->type === 'offline')
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Offline</span>
                                        @elseif($event->type === 'hybrid')
                                        <span class="inline-block bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">Hybrid</span>
                                        @endif
                                    </div>
                                    {{-- =================================== --}}
                                </div>

                                <h3 class="text-xl font-bold font-heading">{{ $event->name }}</h3>

                                {{-- ===== DIUBAH: Menampilkan Lokasi/Info Online secara dinamis ===== --}}
                                <p class="mt-2 text-base text-gray-500">
                                    @if($event->type === 'offline' || $event->type === 'hybrid')
                                    {{-- Mengambil data terjemahan venue --}}
                                    {{ $event->getTranslation('venue', 'id') ?: $event->getTranslation('venue', 'en') }}
                                    @else
                                    The event was held online.
                                    @endif
                                </p>
                                {{-- =============================================================== --}}

                            </div>
                            <div class="px-6 pb-6">
                                <a href="{{ route('events.show', $event) }}" class="text-indigo-600 font-semibold hover:text-indigo-800">
                                    Learn More &rarr;
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif

            <section class="bg-white py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="lg:text-center">

                    </div>
                </div>
            </section>
        </main>

        <footer class="bg-secondary-dark text-white">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 text-center">
                <p>
                    &copy; {{ date('Y') }}
                    <a href="https://virtual.ehef.id/" class="font-semibold hover:underline">www.virtual.ehef.id</a>.
                    All Rights Reserved.
                </p>
            </div>
        </footer>
    </div>
</body>

</html>