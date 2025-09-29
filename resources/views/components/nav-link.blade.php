@props(['active'])

@php
// Base classes untuk semua link
$baseClasses = 'relative inline-flex items-center px-3 py-1 text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out rounded-t-md h-full';

// Classes untuk pseudo-element (garis bawah)
$underlineClasses = "after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:transition-transform after:duration-300";

$classes = ($active ?? false)
// DIUBAH: Tambahkan kembali variabel $underlineClasses dan after:scale-x-100
? $baseClasses . ' bg-greener text-white ' . $underlineClasses . ' after:scale-x-100'
// Jika Tidak Aktif: Tetap seperti semula dengan efek garis bawah saat hover
: $baseClasses . ' text-gray-300 hover:text-white ' . $underlineClasses . ' after:scale-x-0 hover:after:scale-x-100';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>