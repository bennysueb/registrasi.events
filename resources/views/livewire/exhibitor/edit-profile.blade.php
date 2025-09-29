<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Exhibitor Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm-px-6 lg-px-8 space-y-6">

            {{-- CARD 1: INFORMASI INSTANSI --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Informasi Instansi</h2>
                        <p class="mt-1 text-sm text-gray-600">Perbarui informasi publik mengenai instansi Anda.</p>
                    </header>
                    <form wire:submit.prevent="saveInstansi" class="mt-6 space-y-6">

                        <div>
                            <x-input-label for="logo" value="Logo Instansi (Maks. 1MB)" />
                            <div class="mt-4 flex items-center space-x-4">

                                <div class="h-20 w-20 aspect-square rounded-full bg-gray-100 border flex items-center justify-center overflow-hidden relative group">
                                    @if ($instansiForm->logo)
                                    {{-- Preview untuk logo yang baru di-upload --}}
                                    <img src="{{ $instansiForm->logo->temporaryUrl() }}" class="max-h-full max-w-full object-contain">
                                    @elseif ($instansiForm->user->logo_path)
                                    {{-- Menampilkan logo yang sudah ada --}}
                                    <img src="{{ asset('storage/' . $instansiForm->user->logo_path) }}" class="max-h-full max-w-full object-contain">

                                    {{-- Tombol Hapus yang Muncul Saat Hover --}}
                                    <button type="button"
                                        @click="$wire.set('actionToConfirm', 'removeLogo'); $wire.set('showConfirmModal', true)"
                                        class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity"
                                        aria-label="Hapus logo">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                    @else
                                    {{-- Placeholder jika tidak ada logo --}}
                                    <div class="flex items-center justify-center"><i class="fas fa-image text-2xl text-gray-400"></i></div>
                                    @endif
                                </div>
                                <div x-data="{ filename: '' }" class="w-full">
                                    <div class="mt-1 flex items-center justify-between border border-gray-300 rounded-md shadow-sm">
                                        <span x-text="filename || 'Tidak ada file dipilih'" class="px-3 text-sm text-gray-600 truncate"></span>
                                        <label for="logo" class="cursor-pointer inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-r-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Pilih File</label>
                                    </div>
                                    <input @change="filename = $event.target.files[0] ? $event.target.files[0].name : ''" wire:model="instansiForm.logo" id="logo" type="file" class="sr-only">
                                </div>
                            </div>
                            <x-input-error :messages="$errors->get('instansiForm.logo')" class="mt-2" />
                        </div>

                        <div><x-input-label for="nama_instansi" value="Nama Instansi" /><x-text-input wire:model="instansiForm.nama_instansi" id="nama_instansi" type="text" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('instansiForm.nama_instansi')" class="mt-2" /></div>
                        <div>
                            <x-input-label for="booth_number" value="Nomor Booth" />
                            <x-text-input wire:model="instansiForm.booth_number" id="booth_number" type="text" class="mt-1 block w-full" placeholder="eg. A - 104" />
                            <x-input-error :messages="$errors->get('instansiForm.booth_number')" class="mt-2" />
                        </div>
                        <div><x-input-label for="tipe_instansi" value="Tipe Instansi" /><x-text-input wire:model="instansiForm.tipe_instansi" id="tipe_instansi" type="text" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('instansiForm.tipe_instansi')" class="mt-2" /></div>
                        <div><x-input-label for="phone_instansi" value="Telepon Instansi" /><x-text-input wire:model="instansiForm.phone_instansi" id="phone_instansi" type="text" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('instansiForm.phone_instansi')" class="mt-2" /></div>
                        <div><x-input-label for="alamat" value="Alamat Instansi" /><textarea wire:model="instansiForm.alamat" id="alamat" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea><x-input-error :messages="$errors->get('instansiForm.alamat')" class="mt-2" /></div>
                        <div><x-input-label for="description" value="Deskripsi Instansi" /><textarea wire:model="instansiForm.description" id="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"></textarea><x-input-error :messages="$errors->get('instansiForm.description')" class="mt-2" /></div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                            <x-action-message class="me-3" on="saved-instansi">{{ __('Saved.') }}</x-action-message>
                        </div>
                    </form>
                </section>
            </div>

            {{-- CARD 2: INFORMASI KONTAK PERSONAL --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Informasi Kontak & Akun</h2>
                        <p class="mt-1 text-sm text-gray-600">Perbarui informasi kontak personal dan email login Anda.</p>
                    </header>
                    <form wire:submit.prevent="saveContact" class="mt-6 space-y-6">
                        <div><x-input-label for="name" value="Nama Kontak" /><x-text-input wire:model="contactForm.name" id="name" type="text" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('contactForm.name')" class="mt-2" /></div>
                        <div><x-input-label for="email" value="Email" /><x-text-input wire:model="contactForm.email" id="email" type="email" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('contactForm.email')" class="mt-2" /></div>
                        <div><x-input-label for="jabatan" value="Jabatan" /><x-text-input wire:model="contactForm.jabatan" id="jabatan" type="text" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('contactForm.jabatan')" class="mt-2" /></div>
                        <div><x-input-label for="whatsapp" value="Nomor WhatsApp" /><x-text-input wire:model="contactForm.whatsapp" id="whatsapp" type="text" class="mt-1 block w-full" placeholder="cth: 6281234567890" /><x-input-error :messages="$errors->get('contactForm.whatsapp')" class="mt-2" /></div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                            <x-action-message class="me-3" on="saved-kontak">{{ __('Saved.') }}</x-action-message>
                        </div>
                    </form>
                </section>
            </div>

            {{-- CARD 3: MEDIA SOSIAL & WEBSITE --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Media Sosial & Website</h2>
                        <p class="mt-1 text-sm text-gray-600">Tambahkan link untuk memperluas jangkauan promosi Anda.</p>
                    </header>
                    <form wire:submit.prevent="saveSocial" class="mt-6 space-y-6">
                        <div><x-input-label for="website" value="Website" /><x-text-input wire:model="socialForm.website" id="website" type="url" class="mt-1 block w-full" placeholder="https://www.yourcompany.com" /><x-input-error :messages="$errors->get('socialForm.website')" class="mt-2" /></div>
                        <div><x-input-label for="linkedin" value="LinkedIn" /><x-text-input wire:model="socialForm.linkedin" id="linkedin" type="url" class="mt-1 block w-full" placeholder="https://www.linkedin.com/company/yourcompany" /><x-input-error :messages="$errors->get('socialForm.linkedin')" class="mt-2" /></div>
                        <div><x-input-label for="instagram" value="Instagram" /><x-text-input wire:model="socialForm.instagram" id="instagram" type="url" class="mt-1 block w-full" placeholder="https://www.instagram.com/yourusername" /><x-input-error :messages="$errors->get('socialForm.instagram')" class="mt-2" /></div>
                        <div><x-input-label for="facebook" value="Facebook" /><x-text-input wire:model="socialForm.facebook" id="facebook" type="url" class="mt-1 block w-full" placeholder="https://www.facebook.com/yourprofile" /><x-input-error :messages="$errors->get('socialForm.facebook')" class="mt-2" /></div>
                        <div><x-input-label for="youtube_link" value="YouTube" /><x-text-input wire:model="socialForm.youtube_link" id="youtube_link" type="url" class="mt-1 block w-full" placeholder="https://www.youtube.com/yourchannel" /><x-input-error :messages="$errors->get('socialForm.youtube_link')" class="mt-2" /></div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                            <x-action-message class="me-3" on="saved-medsos">{{ __('Saved.') }}</x-action-message>
                        </div>
                    </form>
                </section>
            </div>

            {{-- CARD 4: MATERI DIGITAL --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Materi Digital</h2>
                        <p class="mt-1 text-sm text-gray-600">Upload brosur atau berikan link ke materi promosi Anda.</p>
                    </header>
                    <form wire:submit.prevent="saveMaterial" class="mt-6 space-y-6">
                        <div x-data="{ filename: '' }">
                            <x-input-label for="document" value="Upload Dokumen (PDF/Word/PPT, Maks. 20MB)" />
                            <div class="mt-1 flex items-center justify-between border border-gray-300 rounded-md shadow-sm">
                                <span x-text="filename || 'Tidak ada file dipilih'" class="px-3 text-sm text-gray-600 truncate"></span>
                                <label for="document" class="cursor-pointer inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-r-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Pilih File</label>
                            </div>
                            <input @change="filename = $event.target.files[0] ? $event.target.files[0].name : ''" wire:model="materialForm.document" id="document" type="file" class="sr-only">

                            {{-- Bagian yang Diperbarui --}}
                            @if($materialForm->user?->document_path)
                            <div class="text-sm mt-2 text-gray-600 flex items-center justify-between">
                                <span>
                                    File saat ini: <a href="{{ asset('storage/' . $materialForm->user->document_path) }}" target="_blank" class="text-indigo-600 hover:underline">{{ basename($materialForm->user->document_path) }}</a>
                                </span>

                                <button type="button"
                                    @click="$wire.set('actionToConfirm', 'removeDocument'); $wire.set('showConfirmModal', true)"
                                    class="ml-4 text-red-600 hover:text-red-800 text-xs font-semibold">
                                    [Hapus]
                                </button>
                            </div>
                            @endif

                            <x-input-error :messages="$errors->get('materialForm.document')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="document_link" value="Link Dokumen Eksternal" />
                            <x-text-input wire:model="materialForm.document_link" id="document_link" type="url" class="mt-1 block w-full" />
                            <p class="mt-1 text-xs text-gray-500">Gunakan ini untuk file >20MB. Pastikan link dapat diakses oleh publik.</p>
                            <x-input-error :messages="$errors->get('materialForm.document_link')" class="mt-2" />
                        </div>
                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                            <x-action-message class="me-3" on="saved-materi">{{ __('Saved.') }}</x-action-message>
                        </div>
                    </form>
                </section>
            </div>

            {{-- CARD 5: KEAMANAN --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <section>
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Ubah Password</h2>
                        <p class="mt-1 text-sm text-gray-600">Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.</p>
                    </header>
                    <form wire:submit.prevent="updatePassword" class="mt-6 space-y-6">
                        <div><x-input-label for="current_password" value="Password Saat Ini" /><x-text-input wire:model="passwordForm.current_password" id="current_password" type="password" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('passwordForm.current_password')" class="mt-2" /></div>
                        <div><x-input-label for="password" value="Password Baru" /><x-text-input wire:model="passwordForm.password" id="password" type="password" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('passwordForm.password')" class="mt-2" /></div>
                        <div><x-input-label for="password_confirmation" value="Konfirmasi Password" /><x-text-input wire:model="passwordForm.password_confirmation" id="password_confirmation" type="password" class="mt-1 block w-full" /><x-input-error :messages="$errors->get('passwordForm.password_confirmation')" class="mt-2" /></div>
                        <div class="flex items-center gap-4">
                            <x-primary-button>{{ __('Save') }}</x-primary-button>
                            <x-action-message class="me-3" on="saved-password">{{ __('Saved.') }}</x-action-message>
                        </div>
                    </form>
                </section>
            </div>

        </div>
    </div>

    {{-- Letakkan kode ini sebelum tag penutup </div> paling akhir --}}
    <div
        x-data="{ show: @entangle('showConfirmModal').live }"
        x-show="show"
        x-on:keydown.escape.window="show = false"
        class="fixed inset-0 z-50 overflow-y-auto"
        aria-labelledby="modal-title"
        role="dialog"
        aria-modal="true"
        style="display: none;">
        <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-lg">
                <div class="sm:flex sm:items-start">
                    <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-red-100 rounded-full sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="w-6 h-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                        </svg>
                    </div>
                    <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                        <h3 class="text-lg font-medium leading-6 text-gray-900" id="modal-title">Hapus Item</h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500">Anda yakin ingin menghapus item ini? Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                    </div>
                </div>
                <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
                    <button wire:click="executeDeletion" type="button" class="inline-flex justify-center w-full px-4 py-2 text-base font-medium text-white bg-red-600 border border-transparent rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm">
                        Ya, Hapus
                    </button>
                    <button @click="show = false" type="button" class="inline-flex justify-center w-full px-4 py-2 mt-3 text-base font-medium text-gray-700 bg-white border border-gray-300 rounded-md shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>