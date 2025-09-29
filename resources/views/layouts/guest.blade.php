<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Pengaturan Meta Tag Dinamis --}}
    <title>{{ config('settings.meta_title', config('app.name')) }}</title>
    <meta name="description" content="{{ config('settings.meta_description') }}">
    <meta name="keywords" content="{{ config('settings.meta_keywords') }}">

    {{-- Favicon Dinamis --}}
    @if(config('settings.app_favicon'))
    <link rel="icon" href="{{ asset('storage/' . config('settings.app_favicon')) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Scripts -->

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen bg-gray-100 flex flex-col items-center">

        {{-- ▼▼▼ PASTIKAN BARIS INI ADA DI ATAS $slot ▼▼▼ --}}
        {{-- Navigasi atau logo di bagian atas halaman --}}
        {{-- ====================================================== --}}
        <livewire:layout.navigation />
        <!-- <div class="flex flex-col sm:justify-center items-center bg-gray-100 mt-16">
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </div> -->

        {{-- ====================================================== --}}
        {{-- TAMBAHKAN BLOK INI UNTUK MEMBUAT KONTEN DI TENGAH LAYOUT --}}
        {{-- ====================================================== --}}
        <div class=" max-w-7xl flex flex-col sm:justify-center items-center bg-gray-100 mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mt-6 text-center">
                {{ config('app.name', 'Laravel') }}
            </h2>
            <p class="mt-2 text-gray-600">
                One Step Closer to Study in Europe <br>
                Let ehef.id help you ‘get ready’ before you fly to Europe!
            </p>
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg mt-6">
            {{-- $slot adalah tempat konten dari komponen Livewire Anda akan ditampilkan --}}
            {{ $slot }}
        </div>
    </div>

    {{-- ▼▼▼ PASTIKAN BARIS INI ADA SEBELUM TAG PENUTUP </body> ▼▼▼ --}}
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- ====================================================== --}}
    {{-- TAMBAHKAN BLOK SCRIPT INI --}}
    {{-- ====================================================== --}}
    <script>
        // Menggunakan listener global Livewire
        Livewire.on('registration-successful', (event) => {
            Swal.fire({
                title: 'Registrasi Berhasil!',
                text: 'Silakan periksa email Anda untuk melihat QR Code.',
                icon: 'success',
                confirmButtonText: 'OK',
                allowOutsideClick: false,
                allowEscapeKey: false
            }).then((result) => {
                if (result.isConfirmed) {
                    // Arahkan ke dashboard setelah mengklik OK
                    window.location.href = '/dashboard';
                }
            });
        });
    </script>
</body>

</html>