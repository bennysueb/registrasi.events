<div>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Global Email Broadcast
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            {{-- Notifikasi --}}
            @if (session()->has('message'))
            <div class="mb-4 rounded-lg bg-green-100 p-4 text-sm text-green-700" role="alert">
                {{ session('message') }}
            </div>
            @endif

            <div class="mb-4 flex justify-between items-center">
                <p class="text-gray-600">Total Penerima: <span class="font-bold">{{ $totalRecipients }}</span> pengguna unik.</p>
                <x-primary-button wire:click="create">
                    Buat Template Global Baru
                </x-primary-button>
            </div>

            {{-- Daftar Template --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-semibold">Daftar Template Global</h3>
                    <div class="mt-4 space-y-4">
                        @forelse ($templates as $template)
                        <div class="flex items-center justify-between p-4 border rounded-md">
                            <div>
                                <p class="font-bold">{{ $template->subject }}</p>
                                <p class="text-sm text-gray-500">Dibuat pada: {{ $template->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <x-secondary-button wire:click="openSendModal({{ $template->id }})">Kirim</x-secondary-button>
                                <x-primary-button wire:click="edit({{ $template->id }})">Edit</x-primary-button>
                                <x-danger-button wire:click="delete({{ $template->id }})" wire:confirm="Anda yakin ingin menghapus template global ini?">
                                    Hapus
                                </x-danger-button>
                            </div>
                        </div>
                        @empty
                        <p class="text-gray-500">Belum ada template global yang dibuat.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            @if($templates->hasPages())
            <div class="mt-4">
                {{ $templates->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- Modal Form Editor --}}
    <x-dialog-modal wire:model.live="showModal">
        <x-slot name="title">
            {{ $editingTemplateId ? 'Edit Template Global' : 'Buat Template Global Baru' }}
        </x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <x-input-label for="subject" value="Subjek Email" />
                    <x-text-input id="subject" type="text" class="block w-full mt-1" wire:model.blur="subject" />
                    @error('subject') <x-input-error :messages="$errors->get('subject')" class="mt-2" /> @enderror
                </div>
                <div>
                    <x-input-label for="banner" value="Banner Email (Opsional)" />
                    <input id="banner" type="file" class="block w-full mt-1" wire:model="banner">
                    @error('banner') <x-input-error :messages="$errors->get('banner')" class="mt-2" /> @enderror
                    @if ($existingBannerPath && !$banner)
                    <img src="{{ asset('storage/' . $existingBannerPath) }}" class="object-cover w-48 mt-2 border rounded-md">
                    @elseif ($banner)
                    <img src="{{ $banner->temporaryUrl() }}" class="object-cover w-48 mt-2 border rounded-md">
                    @endif
                </div>
                <div wire:ignore x-data="{ content: @entangle('content') }" x-init="
                    ClassicEditor.create($refs.editor_content)
                        .then(editor => {
                            if (content) { editor.setData(content); }
                            editor.model.document.on('change:data', () => { content = editor.getData(); });
                            $wire.on('set-content', (event) => { editor.setData(event.content); });
                            $wire.on('init-create-modal', () => { editor.setData(''); });
                        })
                        .catch(error => console.error(error));
                ">
                    <x-input-label for="content" value="Konten Email" />
                    <textarea x-ref="editor_content" class="hidden">{{ $content }}</textarea>
                </div>
                @error('content') <x-input-error :messages="$errors->get('content')" class="mt-2" /> @enderror
                <div class="p-4 mt-4 text-sm text-gray-700 bg-gray-100 border rounded-md">
                    <h4 class="font-bold">Placeholder yang Tersedia:</h4>
                    <ul class="mt-2 text-xs list-disc list-inside">
                        <li><code>@{{ nama_peserta }}</code></li>
                        <li><code>@{{ app_name }}</code></li>
                    </ul>
                </div>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="closeModal">Batal</x-secondary-button>
            <x-primary-button class="ml-2" wire:click="save">Simpan Template</x-primary-button>
        </x-slot>
    </x-dialog-modal>

    {{-- Modal Pengiriman Email --}}
    <x-dialog-modal wire:model.live="showSendModal">
        <x-slot name="title">
            Kirim Global Broadcast
        </x-slot>
        <x-slot name="content">
            <div class="p-4 text-sm text-yellow-700 bg-yellow-100 border-l-4 border-yellow-500" role="alert">
                <p class="font-bold">Perhatian!</p>
                <p>Tindakan ini akan mengirim email ke **{{ $totalRecipients }}** pengguna unik. Pastikan konten dan subjek sudah benar.</p>
            </div>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$set('showSendModal', false)">Batal</x-secondary-button>
            <x-danger-button class="ml-2" wire:click="sendEmail" wire:loading.attr="disabled">
                Kirim Sekarang
            </x-danger-button>
        </x-slot>
    </x-dialog-modal>
</div>