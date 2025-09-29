<?php

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Mail\ExhibitorRegistered;
use Illuminate\Support\Facades\Mail;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $nama_instansi = '';
    public string $jabatan = '';
    public string $phone_number = '';
    public string $alamat = '';

    /**
     * Handle an incoming registration request for exhibitors.
     */
    public function registerExhibitor(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
            'nama_instansi' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        // BAGIAN PENTING: Memberikan peran 'Exhibitor' secara otomatis
        $user->assignRole('Exhibitor');

        event(new Registered($user));

        // logika QR Code & Email di sini
        Mail::to($user->email)->send(new ExhibitorRegistered($user));

        Auth::login($user);

        // Untuk sementara, arahkan ke dashboard biasa.
        // Nanti kita akan buatkan rute khusus untuk dashboard exhibitor.
        $this->dispatch('registration-successful');
    }
}; ?>

<div>
    {{-- Form ini mirip dengan registrasi biasa, tapi dengan field tambahan --}}
    <form wire:submit="registerExhibitor">
        <div>
            <x-input-label for="name" :value="__('Nama Lengkap')" />
            <x-text-input wire:model="name" id="name" class="block mt-1 w-full" type="text" name="name" required autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" class="block mt-1 w-full" type="email" name="email" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="nama_instansi" :value="__('Nama Instansi')" />
            <x-text-input wire:model="nama_instansi" id="nama_instansi" class="block mt-1 w-full" type="text" name="nama_instansi" required />
            <x-input-error :messages="$errors->get('nama_instansi')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="jabatan" :value="__('Jabatan')" />
            <x-text-input wire:model="jabatan" id="jabatan" class="block mt-1 w-full" type="text" name="jabatan" required />
            <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone_number" :value="__('Nomor Telepon')" />
            <x-text-input wire:model="phone_number" id="phone_number" class="block mt-1 w-full" type="text" name="phone_number" required />
            <x-input-error :messages="$errors->get('phone_number')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="alamat" :value="__('Alamat Instansi')" />
            <textarea wire:model="alamat" id="alamat" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" name="alamat" required rows="3"></textarea>
            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ showPassword: false }">
            <x-input-label for="password" :value="__('Password')" />
            <div class="relative">
                {{-- Input untuk type="password" (default) --}}
                <div x-show="!showPassword">
                    <x-text-input wire:model="password" id="password" class="block mt-1 w-full" type="password" name="password" required />
                </div>
                {{-- Input untuk type="text" (saat password ditampilkan) --}}
                <div x-show="showPassword" style="display: none;">
                    <x-text-input wire:model="password" id="password_visible" class="block mt-1 w-full" type="text" name="password_visible" required />
                </div>

                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700">
                    <i class="fas fa-eye" x-show="!showPassword"></i>
                    <i class="fas fa-eye-slash" x-show="showPassword" style="display: none;"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4" x-data="{ showPassword: false }">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <div class="relative">
                {{-- Input untuk type="password" (default) --}}
                <div x-show="!showPassword">
                    <x-text-input wire:model="password_confirmation" id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                </div>
                {{-- Input untuk type="text" (saat password ditampilkan) --}}
                <div x-show="showPassword" style="display: none;">
                    <x-text-input wire:model="password_confirmation" id="password_confirmation_visible" class="block mt-1 w-full" type="text" name="password_confirmation_visible" required />
                </div>

                <button type="button" @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-500 hover:text-gray-700">
                    <i class="fas fa-eye" x-show="!showPassword"></i>
                    <i class="fas fa-eye-slash" x-show="showPassword" style="display: none;"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}" wire:navigate>
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register as Exhibitor') }}
            </x-primary-button>
        </div>
    </form>
</div>