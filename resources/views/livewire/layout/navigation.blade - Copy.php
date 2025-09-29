<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Collection;
use Livewire\Volt\Component;
use App\Models\MenuItem;

new class extends Component
{
    public Collection $publicMenuItems;

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }

    /**
     * Mount the component and fetch the menu items.
     */
    public function mount(): void
    {
        $this->publicMenuItems = MenuItem::whereNull('parent_id')
            ->with('children') // Eager load submenus
            ->orderBy('order')
            ->get();
    }
}; ?>

<div class="w-full bg-white shadow-md">
    <div class="bg-primary text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0">
                    <a href="{{ route('home') }}" wire:navigate>
                        {{-- Cek apakah ada logo yang diunggah --}}
                        @if(config('settings.app_logo'))
                        {{-- Jika ada, tampilkan gambar logo --}}
                        <img class="block h-12 w-auto" src="{{ asset('storage/' . config('settings.app_logo')) }}" alt="{{ config('settings.app_name', 'Logo') }}">
                        @else
                        {{-- Jika tidak ada, tampilkan teks nama aplikasi --}}
                        <h1 class="font-heading text-xl font-bold">{{ config('settings.app_name', 'AIGIS 2026') }}</h1>
                        @endif
                    </a>
                </div>
                <div class="hidden sm:block">
                    <livewire:language-switcher />
                </div>
            </div>
        </div>
    </div>

    <nav x-data="{ open: false }" class="bg-secondary-dark border-b border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex text-white">
                    @guest
                    {{-- MENU PUBLIK BARU --}}
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        @foreach($publicMenuItems as $item)
                        {{-- Jika tidak punya anak (bukan dropdown) --}}
                        @if($item->children->isEmpty())
                        <x-nav-link :href="$item->link" :active="request()->url() == url($item->link)" wire:navigate>
                            {{ $item->label }}
                        </x-nav-link>
                        {{-- Jika punya anak (jadikan dropdown) --}}
                        @else
                        <div class="relative flex" x-data="{ open: false }">
                            <button @click="open = !open" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-gray-300 hover:text-white text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                <span>{{ $item->label }}</span>
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" class="origin-top-left absolute left-0 mt-12 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50" style="display: none;">
                                <div class="py-1">
                                    @foreach($item->children as $child)
                                    <x-dropdown-link :href="$child->link" wire:navigate>{{ $child->label }}</x-dropdown-link>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    @endguest
                </div>

                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    @auth

                    <livewire:layout.notification-bell />

                    {{-- ====================================================== --}}
                    {{-- BARU: Cek apakah pengguna punya peran (role) --}}
                    {{-- Seluruh menu admin hanya akan tampil jika user punya role. --}}
                    {{-- ====================================================== --}}
                    @if(Auth::user()->roles->isNotEmpty())
                    <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                        {{-- DIUBAH: Link ke Admin Dashboard, teks lebih jelas --}}
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" wire:navigate>
                            {{ __('Admin Dashboard') }}
                        </x-nav-link>

                        @can('manage events')
                        <x-nav-link :href="route('admin.events.index')" :active="request()->routeIs('admin.events.*')" wire:navigate>
                            {{ __('Events') }}
                        </x-nav-link>
                        @endcan

                        @can('manage pages')
                        <x-nav-link :href="route('admin.pages.index')" :active="request()->routeIs('admin.pages.index')" wire:navigate>
                            {{ __('Pages') }}
                        </x-nav-link>
                        @endcan

                        @can('manage media')
                        <x-nav-link :href="route('admin.media.index')" :active="request()->routeIs('admin.media.index')" wire:navigate>
                            {{ __('Media Library') }}
                        </x-nav-link>
                        @endcan

                        {{-- Dropdown untuk News (tidak berubah) --}}
                        <div class="relative flex" x-data="{ open: false }">
                            @can('manage news')
                            <button @click="open = !open" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.news.*') ? 'border-primary text-accent' : 'border-transparent text-gray-300 hover:text-white' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                <span>News</span>
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            @endcan

                            <div x-show="open" @click.away="open = false" class="origin-top-left absolute left-0 mt-12 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                <div class="py-1">
                                    <x-dropdown-link :href="route('admin.news.index')" wire:navigate>GreenNews</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.news.categories')" wire:navigate>Categories</x-dropdown-link>
                                </div>
                            </div>
                        </div>

                        {{-- Dropdown untuk Settings (tidak berubah) --}}
                        <div class="relative flex" x-data="{ open: false }">

                            <button @click="open = !open" class="inline-flex items-center px-1 pt-1 border-b-2 {{ request()->routeIs('admin.forms.*', 'admin.users.*', 'admin.roles.*') ? 'border-primary text-accent' : 'border-transparent text-gray-300 hover:text-white' }} text-sm font-medium leading-5 focus:outline-none transition duration-150 ease-in-out">
                                <span>Settings</span>
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="open" @click.away="open = false" class="origin-top-left absolute left-0 mt-12 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                <div class="py-1">
                                    @can('manage application settings')
                                    <x-dropdown-link :href="route('admin.settings.index')" wire:navigate>Application Settings</x-dropdown-link>
                                    @endcan
                                    {{-- Hanya tampilkan menu ini jika user memiliki permission 'manage forms' --}}
                                    @can('manage forms')
                                    <x-dropdown-link :href="route('admin.forms.index')" wire:navigate>Custom Forms</x-dropdown-link>
                                    @endcan
                                    {{-- Hanya tampilkan menu ini jika user memiliki permission 'manage users' atau 'manage roles_permissions' --}}
                                    @canany(['manage users', 'manage roles_permissions'])
                                    <div class="border-t border-gray-100"></div>
                                    @endcanany
                                    @can('manage users')
                                    <x-dropdown-link :href="route('admin.users.index')" wire:navigate>Users</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.roles.index')" wire:navigate>Roles & Permissions</x-dropdown-link>
                                    @endcan
                                    @can('manage section templates')
                                    <x-dropdown-link :href="route('admin.section-templates.index')" :active="request()->routeIs('admin.section-templates.index')" wire:navigate>
                                        {{ __('Section Templates') }}
                                    </x-dropdown-link>
                                    @endcan

                                    @can('manage menus')
                                    <x-dropdown-link :href="route('admin.menus.index')" wire:navigate>
                                        {{ __('Menu Manager') }}
                                    </x-dropdown-link>
                                    @endcan
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-300 bg-secondary-dark hover:text-white focus:outline-none transition ease-in-out duration-150">
                                    <div>{{ Auth::user()->name }}</div>
                                    <div class="ms-1">
                                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                {{-- ====================================================== --}}
                                {{-- BARU: Logika untuk menampilkan link yang relevan --}}
                                {{-- ====================================================== --}}
                                @if(Auth::user()->roles->isEmpty())
                                {{-- Untuk Pengguna Biasa (tidak punya role) --}}
                                <x-dropdown-link :href="route('dashboard')" wire:navigate>
                                    {{ __('My Dashboard') }}
                                </x-dropdown-link>
                                @else
                                {{-- Untuk Admin/Pengguna dengan Peran --}}
                                <x-dropdown-link :href="route('admin.dashboard')" wire:navigate>
                                    {{ __('Go to Admin') }}
                                </x-dropdown-link>
                                @endif

                                <x-dropdown-link :href="route('profile')" wire:navigate>
                                    {{ __('My Profile') }}
                                </x-dropdown-link>

                                <div class="border-t border-gray-100"></div>

                                <x-dropdown-link wire:click="logout" style="cursor: pointer;">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </x-slot>
                        </x-dropdown>
                    </div>
                    @else
                    {{-- Menu untuk pengunjung (tidak login) --}}
                    <div class="space-x-8">
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-300 hover:text-white">Log in</a>
                        <a href="{{ route('register') }}" class="text-sm font-medium text-gray-300 hover:text-white">Register</a>
                    </div>
                    @endguest
                </div>
            </div>
        </div>
        {{-- Kita akan perbaiki bagian ini nanti jika diperlukan, fokus ke desktop dulu --}}
    </nav>
</div>