<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EHEF Indonesia - European Higher Education Fair</title>

    {{-- Font dari Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    {{-- Font Awesome untuk Ikon --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    {{-- Memuat CSS dan JS dari proyek Anda --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="text-gray-800">


        <header>
            {{-- Komponen navigasi Livewire Anda akan dimuat di sini --}}
            <livewire:layout.navigation />
        </header>

        <main>
            {{-- 2. BAGIAN HERO (GAMBAR UTAMA) --}}
            <section class="bg-white">
                <div class="grid grid-cols-1 lg:grid-cols-2">
                    {{-- KOLOM KIRI: GAMBAR (yang bisa berubah) --}}
                    <div>
                        <picture>
                            {{-- Untuk layar 1024px atau lebih besar, gunakan gambar desktop --}}
                            <source media="(min-width: 1024px)" srcset="{{ asset('images/illustration.webp') }}">

                            {{-- Untuk layar yang lebih kecil, gunakan gambar mobile (fallback) --}}
                            <img src="{{ asset('images/illustration-m.webp') }}" alt="EHEF European Higher Education Fair 2025" class="w-full h-full object-cover">
                        </picture>
                    </div>

                    {{-- KOLOM KANAN: TEKS DENGAN LATAR KUNING --}}
                    <div class="bg-accent flex items-center">
                        <div class="p-8 md:p-16 w-full">
                            <h1 class="text-3xl md:text-4xl font-extrabold font-heading text-secondary-dark">
                                LET'S STUDY IN EUROPE!
                            </h1>

                            {{-- Daftar Fitur --}}
                            <div class="mt-6 space-y-3">
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-secondary-dark text-lg mr-3"></i>
                                    <span class="text-md text-gray-800">More than 90 institutions</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-secondary-dark text-lg mr-3"></i>
                                    <span class="text-md text-gray-800">Direct consultation</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-secondary-dark text-lg mr-3"></i>
                                    <span class="text-md text-gray-800">Pre-event webinar series</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-check-circle text-secondary-dark text-lg mr-3"></i>
                                    <span class="text-md text-gray-800">Scholarships Information</span>
                                </div>
                            </div>

                            {{-- Tombol Register --}}
                            <div class="mt-8">
                                <a href="{{ route('register') }}" class="inline-block bg-secondary-dark text-white font-bold py-3 px-8 rounded-lg text-md hover:bg-gray-700 transition-colors duration-300 shadow-lg">
                                    Register Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            @if($featuredEvents->isNotEmpty())
            <section class="bg-gray-50 py-20">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl font-bold font-heading text-secondary-dark text-center mb-16">Featured Events</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($featuredEvents as $event)
                        <div class="bg-white overflow-hidden shadow-lg rounded-lg flex flex-col hover:scale-105 transition-transform duration-300">
                            @if($event->hasMedia())
                            <img src="{{ $event->getFirstMediaUrl('default', 'card-banner') }}" alt="{{ $event->name }}" class="w-full h-56 object-cover">
                            @else
                            <div class="w-full h-56 bg-primary"></div>
                            @endif

                            <div class="p-6 ">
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

                            <div class="flex-grow"></div>

                            <div class="px-6 pb-6">
                                <hr>
                            </div>

                            <div>
                                <div class="px-6 pb-4">
                                    <p class="text-gray-600 text-sm line-clamp-3">
                                        {!! Str::limit(strip_tags($event->description), 400, '...') !!}
                                    </p>
                                </div>
                            </div>

                            <div class="px-6 pb-6 mt-4">
                                <a href="{{ route('events.show', $event) }}" class="block w-full bg-secondary-dark text-white font-bold py-3 px-8 rounded-lg text-md hover:bg-gray-700 transition-colors duration-300 shadow-lg text-center">
                                    Learn More &rarr;
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </section>
            @endif


            <section class="bg-gray-50 py-20">
                {{-- Kontainer dengan lebar max-w-screen-2xl sesuai permintaan --}}
                <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">

                    {{-- Judul Bagian --}}
                    <h2 class="text-4xl font-bold font-heading text-secondary-dark text-center mb-16">
                        Why Participate in EHEF 2025?
                    </h2>

                    {{-- Grid untuk Kartu --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                        {{-- Kartu 1: 90+ Institutions --}}
                        <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-md text-center hover:shadow-xl transition-shadow duration-300">
                            <div class="flex justify-center mb-6">
                                <div class="flex items-center justify-center h-20 w-20 rounded-full bg-blue-100">
                                    <span class="text-3xl font-bold text-blue-600">90+</span>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-secondary-dark mb-2">Meet Over 90 Institutions</h3>
                            <p class="text-gray-600">
                                Explore a wide range of top universities and institutions from 12 European countries, all in one place.
                            </p>
                        </div>

                        {{-- Kartu 2: Find Study Destination --}}
                        <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-md text-center hover:shadow-xl transition-shadow duration-300">
                            <div class="flex justify-center mb-6">
                                <div class="flex items-center justify-center h-20 w-20 rounded-full bg-blue-100">
                                    <i class="fas fa-map-marker-alt text-3xl text-blue-600"></i>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-secondary-dark mb-2">Find Your Study Destination</h3>
                            <p class="text-gray-600">
                                Discover the country that fits your academic goals, lifestyle and future plans.
                            </p>
                        </div>

                        {{-- Kartu 3: Research Universities --}}
                        <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-md text-center hover:shadow-xl transition-shadow duration-300">
                            <div class="flex justify-center mb-6">
                                <div class="flex items-center justify-center h-20 w-20 rounded-full bg-blue-100">
                                    <i class="fas fa-magnifying-glass text-3xl text-blue-600"></i>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-secondary-dark mb-2">Research Target Universities</h3>
                            <p class="text-gray-600">
                                Gather insights on entry requirements, programs, and campus life directly from official reps.
                            </p>
                        </div>

                        {{-- Kartu 4: Select Study Program --}}
                        <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-md text-center hover:shadow-xl transition-shadow duration-300">
                            <div class="flex justify-center mb-6">
                                <div class="flex items-center justify-center h-20 w-20 rounded-full bg-blue-100">
                                    <i class="fas fa-book-open text-3xl text-blue-600"></i>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-secondary-dark mb-2">Select a Study Program</h3>
                            <p class="text-gray-600">
                                Learn about degrees in engineering, arts, social sciences, sustainability, and more.
                            </p>
                        </div>

                        {{-- Kartu 5: Explore Scholarships --}}
                        <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-md text-center hover:shadow-xl transition-shadow duration-300">
                            <div class="flex justify-center mb-6">
                                <div class="flex items-center justify-center h-20 w-20 rounded-full bg-blue-100">
                                    <i class="fas fa-graduation-cap text-3xl text-blue-600"></i>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-secondary-dark mb-2">Explore Scholarships Opportunities</h3>
                            <p class="text-gray-600">
                                Find out which funding options are available for Indonesian students, including Erasmus+ and national scholarships.
                            </p>
                        </div>

                        {{-- Kartu 6: Direct Consultation --}}
                        <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-md text-center hover:shadow-xl transition-shadow duration-300">
                            <div class="flex justify-center mb-6">
                                <div class="flex items-center justify-center h-20 w-20 rounded-full bg-blue-100">
                                    <i class="fas fa-comments text-3xl text-blue-600"></i>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-secondary-dark mb-2">Direct Consultation with Universities</h3>
                            <p class="text-gray-600">
                                Find out which funding options are available for Indonesian students, including Erasmus+ and national scholarships.
                            </p>
                        </div>
                    </div>
                </div>
            </section>


            <section class="bg-stone-50 py-20">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                    <div class="inline-flex items-center bg-yellow-100 text-yellow-800 text-sm font-semibold px-4 py-2 rounded-full mb-6">
                        <i class="fas fa-ticket-alt mr-2"></i>
                        Registration Open
                    </div>

                    <h2 class="text-4xl font-bold font-heading text-secondary-dark mb-4">
                        Ready to Start Your Journey?
                    </h2>

                    <p class="text-gray-600 text-lg mb-4">
                        Registration is free and simple. Secure your spot at EHEF Indonesia 2025, the largest European higher education fair in Indonesia, featuring over 90 institutions from 12 countries. Gain access to webinars, direct consultation sessions, and all exclusive activities during the event.
                    </p>

                    <p class="text-gray-600 text-md mb-8 max-w-xl mx-auto">
                        By registering as a user on this platform, you can easily manage all your event registrations in one account. Track your registration status, access exclusive features, and enjoy a more organized experience throughout EHEF 2025.
                    </p>

                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center bg-yellow-500 text-gray-900 font-bold py-4 px-8 rounded-lg text-lg hover:bg-yellow-400 transition-colors duration-300 shadow-lg">
                        Register for Free Now
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>

                    <p class="mt-6 text-gray-600">
                        Already registered? <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Login here</a>
                    </p>

                </div>
            </section>


            <section class="bg-white py-20">
                <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">

                    {{-- Grid container untuk 2 kolom --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                        {{-- KOLOM KIRI: Informasi Teks --}}
                        <div>
                            <span class="inline-block bg-blue-100 text-blue-600 text-sm font-semibold px-4 py-1 rounded-full mb-4">
                                Event Details
                            </span>
                            <h2 class="text-4xl font-bold font-heading text-secondary-dark mb-4">
                                Schedule & Location
                            </h2>
                            <p class="text-gray-600 max-w-lg mb-8">
                                Mark your calendar! Join us for EHEF Indonesia 2025 in two major cities. Experience the best of European higher education through physical and virtual interactions.
                            </p>

                            {{-- Daftar Lokasi --}}
                            <div class="space-y-6">
                                {{-- Lokasi 1: Yogyakarta --}}
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-calendar-alt text-3xl text-blue-600 mt-1"></i>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-bold text-lg text-secondary-dark">Yogyakarta</p>
                                        <p class="text-gray-600">6 November 2025</p>
                                    </div>
                                </div>
                                {{-- Lokasi 2: Jakarta --}}
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <i class="fas fa-calendar-alt text-3xl text-blue-600 mt-1"></i>
                                    </div>
                                    <div class="ml-4">
                                        <p class="font-bold text-lg text-secondary-dark">Jakarta</p>
                                        <p class="text-gray-600">8 - 9 November 2025</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- KOLOM KANAN: Visual Box --}}
                        <div class="flex justify-center">
                            <div class="w-full max-w-sm p-28 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center text-center">
                                <i class="fas fa-map-marker-alt text-7xl text-blue-400 mb-4"></i>
                                <h3 class="text-xl font-bold text-secondary-dark">Event Locations</h3>
                                <p class="text-gray-600">Yogyakarta & Jakarta</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

            <section class="bg-gray-50 py-20">
                <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">

                    {{-- Grid container untuk 2 kolom --}}
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                        {{-- KOLOM KIRI: Gambar Peta Eropa --}}
                        <div class="flex justify-center">
                            {{-- CATATAN: Ganti 'src' dengan path gambar peta Eropa Anda --}}
                            <img src="{{ asset('images/do-you-know.webp') }}" alt="Map of Europe with EU stars" class="w-full max-w-lg h-auto">
                        </div>

                        {{-- KOLOM KANAN: Informasi Teks --}}
                        <div>
                            <span class="inline-block bg-blue-100 text-blue-600 text-sm font-semibold px-4 py-1 rounded-full mb-4">
                                Statistics
                            </span>
                            <h2 class="text-4xl font-bold font-heading text-secondary-dark mb-6">
                                Do you know?
                            </h2>

                            {{-- Kelompok paragraf --}}
                            <div class="space-y-4 text-gray-700 text-lg font-bold leading-relaxed">
                                <p>
                                    Over 11,000 Indonesian students are already studying in Europe.
                                </p>
                                <p>
                                    More than 1,200 scholarships are awarded to Indonesians every year by the EU and its Member States, including full and partial funding options
                                </p>
                                <p>
                                    Europe offers world-class education, global job prospects, and international experience, at a surprisingly affordable cost.
                                </p>
                                <p>
                                    Whether you're aiming for green engineering, digital innovation, or social sciences, Europe has a place for you.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>


            <section class="bg-gray-50 py-20">
                <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                    <h2 class="text-4xl font-bold font-heading text-secondary-dark">
                        Why Study In Europe?
                    </h2>
                    <p class="mt-4 max-w-3xl mx-auto text-gray-600 text-lg">
                        If you are looking for a place to continue your education, look no further. You will find excellent and affordable education in a multilingual society. The European Union offers a strong and resilient economy that boasts a quality lifestyle.
                    </p>

                    <div class="mt-16 grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-6">

                        {{-- Item 1 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-compass text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">Discover Your Career Path</h3>
                                <p class="text-gray-600">Europe's top institutions connect you with global industries.</p>
                            </div>
                        </div>

                        {{-- Item 2 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-globe text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">World-Class Education</h3>
                                <p class="text-gray-600">Study at renowned universities known for academic excellence and research.</p>
                            </div>
                        </div>

                        {{-- Item 3 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-book-open text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">Countless Study Options</h3>
                                <p class="text-gray-600">From engineering to arts, sustainability to social sciences, there's a program for every passion.</p>
                            </div>
                        </div>

                        {{-- Item 4 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-dollar-sign text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">Affordable & Accessible</h3>
                                <p class="text-gray-600">Enjoy high-quality education with competitive tuition fees and living costs.</p>
                            </div>
                        </div>

                        {{-- Item 5 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-graduation-cap text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">Plenty of Scholarships</h3>
                                <p class="text-gray-600">Many EU countries offer scholarships and funding for Indonesian students.</p>
                            </div>
                        </div>

                        {{-- Item 6 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-suitcase-rolling text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">Travel and Explore</h3>
                                <p class="text-gray-600">Study in one country, travel across borders, broaden your worldview while earning your degree.</p>
                            </div>
                        </div>

                        {{-- Item 7 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-users text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">Live in a Multicultural Society</h3>
                                <p class="text-gray-600">Experience Europe's rich history, diverse languages, and welcoming communities.</p>
                            </div>
                        </div>

                        {{-- Item 8 --}}
                        <div class="bg-white p-6 rounded-xl border border-gray-200 flex items-center text-left shadow-md hover:shadow-xl transition-shadow duration-300">
                            <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100">
                                <i class="fas fa-map-marked-alt text-xl text-blue-600"></i>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-lg text-secondary-dark">A Great Place to Live & Learn</h3>
                                <p class="text-gray-600">Europe ranks high in safety, quality of life, and student happiness.</p>
                            </div>
                        </div>

                    </div>
                </div>
            </section>



            <section class="bg-white pt-10 pb-20">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

                    {{-- Tag "Partners" --}}
                    <div class="inline-flex items-center bg-yellow-100 text-yellow-800 text-sm font-semibold px-4 py-2 rounded-full mb-6">
                        <i class="fas fa-handshake mr-2"></i>
                        Partners
                    </div>

                    {{-- Judul "Funded by" --}}
                    <h2 class="text-4xl font-bold font-heading text-secondary-dark mb-8">
                        This Event is Funded by
                    </h2>

                    {{-- Logo Funder Utama --}}
                    <div class="flex justify-center mb-16">
                        {{-- GANTI src DENGAN LOGO EU ANDA --}}
                        <img src="https://upload.wikimedia.org/wikipedia/commons/b/b7/Flag_of_Europe.svg" alt="European Union Flag" class="h-24 w-auto">
                    </div>

                    {{-- Judul "Support by" --}}
                    <h3 class="text-3xl font-bold font-heading text-secondary-dark mb-8">
                        Support by
                    </h3>

                    {{-- Grid Logo Sponsor --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-x-8 gap-y-12 items-center">
                        {{-- Logo 1 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Belgium-StudyInFlanders&Brussels.webp') }}" alt="Sponsor Logo 1" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 2 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Belgium-Wallonie-BruxellesInternational.webp') }}" alt="Sponsor Logo 2" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 3 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Denmark-EmbassyofDenmark.webp') }}" alt="Sponsor Logo 3" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 4 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Finland-StudyinFinland.webp') }}" alt="Sponsor Logo 4" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 5 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/France-CampusFranceIndonesia.webp') }}" alt="Sponsor Logo 5" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 6 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Germany-DAAD.webp') }}" alt="Sponsor Logo 6" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 7 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Hungary-StudyinHungary.webp') }}" alt="Sponsor Logo 7" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 8 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Ireland-EducationInIreland.webp') }}" alt="Sponsor Logo 8" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 9 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Italy-Uni-Italia.webp') }}" alt="Sponsor Logo 9" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 10 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Netherlands-EmbassyoftheKingdomoftheNetherlands.webp') }}" alt="Sponsor Logo 10" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 11 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Poland-EmbassyofPoland.webp') }}" alt="Sponsor Logo 11" class="max-h-36 w-auto">
                        </div>
                        {{-- Logo 12 --}}
                        <div class="flex justify-center">
                            <img src="{{ asset('images/logos/Sweden-StudyinSweden.webp') }}" alt="Sponsor Logo 12" class="max-h-36 w-auto">
                        </div>
                    </div>

                </div>
            </section>

            {{-- Footer --}}
            <footer class="bg-footer text-gray-300">
                <div class="max-w-screen-2xl mx-auto py-16 px-4 sm:px-6 lg:px-8">

                    {{-- Grid 4 kolom untuk konten utama footer --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                        {{-- Kolom 1: About --}}
                        <div>
                            <div class="flex items-center mb-4">
                                {{-- Ganti src dengan path logo Anda --}}
                                <img src="{{ asset('images/logo-dark.webp') }}" alt="EHEF Indonesia Logo" class="h-10 w-auto mr-3">
                                <span class="text-white font-bold text-xl">EHEF Indonesia</span>
                            </div>
                            <p class="max-w-xs">
                                The official platform for the European Higher Education Fair in Indonesia. Your gateway to world-class education in Europe.
                            </p>
                        </div>

                        {{-- Kolom 2: Navigation --}}
                        <div>
                            <h3 class="text-white font-semibold tracking-wider uppercase mb-4">Navigation</h3>
                            <nav class="space-y-2">
                                <a href="#" class="block hover:text-white transition-colors">Home</a>
                                <a href="#" class="block hover:text-white transition-colors">Pre-Event</a>
                                <a href="#" class="block hover:text-white transition-colors">Presentations</a>
                                <a href="#" class="block hover:text-white transition-colors">Programmes</a>
                                <a href="#" class="block hover:text-white transition-colors">Exhibitors</a>
                            </nav>
                        </div>

                        {{-- Kolom 3: Legal --}}
                        <div>
                            <h3 class="text-white font-semibold tracking-wider uppercase mb-4">Legal</h3>
                            <nav class="space-y-2">
                                <a href="#" class="block hover:text-white transition-colors">Privacy Policy</a>
                                <a href="#" class="block hover:text-white transition-colors">Cookie Policy</a>
                                <a href="#" class="block hover:text-white transition-colors">Terms of Service</a>
                                <a href="#" class="block hover:text-white transition-colors">FAQ</a>
                            </nav>
                        </div>

                        {{-- Kolom 4: Contact & Socials --}}
                        <div>
                            <h3 class="text-white font-semibold tracking-wider uppercase mb-4">Contact & Socials</h3>
                            <div class="flex space-x-4 mb-4">
                                <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="hover:text-white transition-colors text-xl"><i class="fab fa-youtube"></i></a>
                            </div>
                            <div class="space-y-2">
                                <div class="flex items-center">
                                    <i class="fas fa-envelope mr-2"></i>
                                    <span>admin@ehef.id</span>
                                </div>
                                <div class="flex items-center">
                                    <i class="fas fa-phone mr-2"></i>
                                    <span>+62 852-1162-5307</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Garis Pemisah dan Copyright --}}
                    <div class="mt-16 border-t border-gray-700 pt-8 text-center text-sm">
                        <p>&copy; {{ date('Y') }} EHEF Indonesia. All Rights Reserved.</p>
                    </div>

                </div>
            </footer>
        </main>
    </div>
</body>

</html>