<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold font-heading mb-8">Upcoming Events</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($events as $event)

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg flex flex-col">
                    {{-- TAMBAHKAN GAMBAR BANNER DI SINI --}}
                    @if($event->hasMedia())
                    <img src="{{ $event->getFirstMediaUrl('default', 'card-banner') }}" alt="{{ $event->name }}" class="w-full h-48 object-cover">
                    @else
                    <div class="w-full h-48 bg-gray-200"></div> {{-- Placeholder jika tidak ada banner --}}
                    @endif
                    {{-- AKHIR DARI GAMBAR BANNER --}}
                    <div class="p-6 text-gray-900 flex-grow">
                        <h2 class="text-2xl font-bold font-heading mb-2">{{ $event->name }}</h2>
                        <p class="text-gray-600 mb-2">{{ $event->start_date->format('l, d F Y') }}</p>
                        <p class="text-gray-500 text-sm">{{ $event->venue }}</p>
                    </div>
                    <div class="px-6 pb-6">
                        <a href="{{ route('events.show', $event) }}" class="inline-block bg-accent text-secondary-dark font-bold py-2 px-4 rounded hover:bg-yellow-400 transition-colors">
                            View Details
                        </a>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 col-span-full">There are no upcoming events at the moment.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>