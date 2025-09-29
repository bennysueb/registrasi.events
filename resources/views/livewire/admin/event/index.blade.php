<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Events') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-end mb-4">
                        <button wire:click="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create New Event
                        </button>
                    </div>

                    @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                    @endif

                    <div class="mb-4">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Search by event name..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>

                    <table class="min-w-full divide-y divide-gray-200 responsive-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name (EN)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quota</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Registrants
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Feedback Control</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($events as $event)
                            <tr>
                                <td data-label="Name (EN)">{{ $event->getTranslation('name', 'en') }}</td>
                                <td data-label="Date">{{ $event->start_date->format('d M Y, H:i') }}</td>
                                <td data-label="Quota">{{ $event->quota }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <a href="{{ route('admin.events.registrants', $event) }}" class="text-blue-600 hover:text-blue-900 hover:underline">
                                        {{ $event->registrations_count }} / {{ $event->quota > 0 ? $event->quota : '∞' }}
                                    </a>
                                </td>

                                <td data-label="Status">
                                    <span class="...">{{ $event->is_active ? 'Active' : 'Inactive' }}</span>
                                </td>

                                <td data-label="Feedback Control" class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-3">
                                        <label for="feedback-toggle-{{ $event->id }}" class="flex items-center cursor-pointer">
                                            <div class="relative">
                                                <input type="checkbox" id="feedback-toggle-{{ $event->id }}" class="sr-only"
                                                    wire:click="toggleFeedbackStatus({{ $event->id }})"
                                                    {{ $event->is_feedback_active ? 'checked' : '' }}>
                                                <div class="block bg-gray-600 w-10 h-6 rounded-full"></div>
                                                <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition"></div>
                                            </div>
                                        </label>
                                        @if($event->is_feedback_active)
                                        <div class="flex flex-col">
                                            <button wire:click="openFeedbackFormModal({{ $event->id }})" class="text-xs text-blue-600 hover:text-blue-800 hover:underline text-left">
                                                {{ $event->feedbackForm ? 'Change Form' : 'Choose Form' }}
                                            </button>
                                            <span class="text-xs text-gray-500 mt-1" title="{{ $event->feedbackForm->name ?? 'No form selected' }}">
                                                {{ $event->feedbackForm ? Str::limit($event->feedbackForm->name, 20) : 'Not selected' }}
                                            </span>
                                        </div>
                                        @endif
                                    </div>
                                </td>

                                <td data-label="Actions">
                                    <x-dropdown align="right" width="48">
                                        <x-slot name="trigger">
                                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                                <div>Actions</div>
                                                <div class="ms-1">
                                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                    </svg>
                                                </div>
                                            </button>
                                        </x-slot>

                                        <x-slot name="content">
                                            <x-dropdown-link :href="route('admin.events.email-templates', $event)" wire:navigate>
                                                {{ __('Email Templates') }}
                                            </x-dropdown-link>
                                            <x-dropdown-link :href="route('admin.checkin.camera', $event)" wire:navigate>
                                                {{ __('Scan with Camera') }}
                                            </x-dropdown-link>
                                            <x-dropdown-link :href="route('admin.checkin.handheld', $event)" wire:navigate>
                                                {{ __('Scan with Handheld') }}
                                            </x-dropdown-link>

                                            <div class="border-t border-gray-100"></div>

                                            <x-dropdown-link :href="route('admin.events.registrants', $event)" wire:navigate>
                                                {{ __('View Registrants') }}
                                            </x-dropdown-link>
                                            <button wire:click="edit({{ $event->id }})" class="w-full text-start block px-4 py-2 text-sm leading-5 text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                                {{ __('Edit') }}
                                            </button>

                                            <div class="border-t border-gray-100"></div>

                                            <button wire:click="delete({{ $event->id }})" onclick="return confirm('Are you sure?')" class="w-full text-start block px-4 py-2 text-sm leading-5 text-red-600 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 transition duration-150 ease-in-out">
                                                {{ __('Delete') }}
                                            </button>

                                            @if($event->feedback_form_id && $event->is_feedback_active)
                                            <div class="border-t border-gray-100"></div>
                                            <x-dropdown-link :href="route('feedback.results.show', $event)" target="_blank">
                                                View Feedback Results
                                            </x-dropdown-link>
                                            @endif

                                            @if($event->type === 'online' || $event->type === 'hybrid')
                                            <div x-data="{ copied: false }" class="inline-block ml-4">
                                                <button
                                                    @click="
                                                        navigator.clipboard.writeText('{{ route('online.checkin.show', $event) }}');
                                                        copied = true;
                                                        setTimeout(() => { copied = false }, 2000);
                                                    "
                                                    class="text-green-600 hover:text-green-900 relative">
                                                    <span x-show="!copied">Copy Check-in Link</span>
                                                    <span x-show="copied" class="text-green-500 font-bold">Copied!</span>
                                                </button>
                                            </div>
                                            @endif
                                        </x-slot>
                                    </x-dropdown>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">No events found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <style>
                        input:checked~.dot {
                            transform: translateX(100%);
                            background-color: #3b82f6;
                            /* Warna biru saat aktif */
                        }

                        input:checked~.block {
                            background-color: #9ca3af;
                            /* Warna latar belakang saat aktif */
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>


    @if($showFeedbackModal)
    <div class="fixed z-20 inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form wire:submit.prevent="assignFeedbackForm">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            Assign Feedback Form
                        </h3>
                        <div class="mt-4">
                            <label for="feedback_form_id_to_assign" class="block text-sm font-medium text-gray-700">Select a form to use for this event</label>
                            <select wire:model.defer="feedback_form_id_to_assign" id="feedback_form_id_to_assign" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                                <option value="">-- Please Select --</option>
                                @foreach($allFeedbackForms as $form)
                                <option value="{{ $form->id }}">{{ $form->name }}</option>
                                @endforeach
                            </select>
                            @error('feedback_form_id_to_assign') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">
                            Assign Form
                        </button>
                        <button type="button" wire:click="closeFeedbackFormModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif


    {{-- Modal Form --}}
    @if($showModal)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 transition-opacity">
                <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
            </div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <form wire:submit.prevent="save">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $isEditMode ? 'Edit Event' : 'Create Event' }}</h3>

                        {{-- Baris 1: Nama Event --}}
                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700">Name (EN)</label><input type="text" wire:model.defer="name_en" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                            <div><label class="block text-sm font-medium text-gray-700">Name (ID)</label><input type="text" wire:model.defer="name_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                        </div>

                        {{-- Baris 2: Tema Event --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700">Theme (EN)</label><input type="text" wire:model.defer="theme_en" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                            <div><label class="block text-sm font-medium text-gray-700">Theme (ID)</label><input type="text" wire:model.defer="theme_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                        </div>

                        {{-- Baris 3: Tanggal --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700">Start Date</label><input type="datetime-local" wire:model.defer="start_date" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                            <div><label class="block text-sm font-medium text-gray-700">End Date</label><input type="datetime-local" wire:model.defer="end_date" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                        </div>

                        {{-- TIPE EVENT --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-medium text-sm text-gray-700">Event Type</label>
                                <div class="flex items-center space-x-4 mt-1">
                                    <label class="flex items-center" wire:key="type-offline">
                                        <input type="radio" wire:model.live="type" value="offline" class="form-radio ...">
                                        <span class="ml-2 text-sm text-gray-600">Offline</span>
                                    </label>
                                    <label class="flex items-center" wire:key="type-online">
                                        <input type="radio" wire:model.live="type" value="online" class="form-radio ...">
                                        <span class="ml-2 text-sm text-gray-600">Online</span>
                                    </label>
                                    <label class="flex items-center" wire:key="type-hybrid">
                                        <input type="radio" wire:model.live="type" value="hybrid" class="form-radio ...">
                                        <span class="ml-2 text-sm text-gray-600">Hybrid</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- BAGIAN OFFLINE (Muncul jika tipe 'offline' atau 'hybrid') --}}
                        @if ($type === 'offline' || $type === 'hybrid')
                        <div class="mt-4 space-y-4 p-4 border rounded-md {{ $type === 'hybrid' ? 'bg-blue-50' : '' }}">
                            <h4 class="font-semibold text-gray-800">Detail Lokasi Offline</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="venue_en" class="block font-medium text-sm text-gray-700">Venue (English)</label>
                                    <input id="venue_en" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="venue_en" />
                                </div>
                                <div>
                                    <label for="venue_id" class="block font-medium text-sm text-gray-700">Venue (Indonesia)</label>
                                    <input id="venue_id" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="venue_id" />
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- JIKA TIPE ONLINE --}}
                        @if ($type === 'online' || $type === 'hybrid')
                        <div class="mt-4 space-y-4 p-4 border rounded-md bg-gray-50">
                            <div>
                                <label for="meeting_link" class="block font-medium text-sm text-gray-700">Meeting Link (e.g., Zoom, GMeet)</label>
                                <input id="meeting_link" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="meeting_link" placeholder="https://zoom.us/j/..." />
                            </div>

                            <div>
                                <label for="platform" class="block font-medium text-sm text-gray-700">Platform</label>
                                <select id="platform" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.live="platform">
                                    <option value="">-- Select Platform --</option>
                                    <option value="Zoom Meeting">Zoom Meeting</option>
                                    <option value="Google Meet">Google Meet</option>
                                    <option value="Microsoft Teams">Microsoft Teams</option>
                                    <option value="Lainnya...">Lainnya...</option>
                                </select>
                            </div>

                            {{-- Info Tambahan Sesuai Platform --}}
                            @if ($platform === 'Zoom Meeting')
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="meeting_id" class="block font-medium text-sm text-gray-700">Meeting ID</label>
                                    <input id="meeting_id" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="meeting_info.meeting_id" />
                                </div>
                                <div>
                                    <label for="passcode" class="block font-medium text-sm text-gray-700">Passcode</label>
                                    <input id="passcode" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="meeting_info.passcode" />
                                </div>
                            </div>
                            @elseif ($platform === 'Lainnya...')
                            <div class="space-y-4">
                                <div>
                                    <label for="platform_name" class="block font-medium text-sm text-gray-700">Platform Name</label>
                                    <input id="platform_name" type="text" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="meeting_info.platform_name" placeholder="e.g., Discord, YouTube Live" />
                                </div>
                                <div>
                                    <label for="instructions" class="block font-medium text-sm text-gray-700">Joining Instructions</label>
                                    <textarea id="instructions" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" wire:model.defer="meeting_info.instructions"></textarea>
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                        {{-- Baris 5: Kuota & Status --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div><label class="block text-sm font-medium text-gray-700">Quota</label><input type="number" wire:model.defer="quota" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                            <div><label class="block text-sm font-medium text-gray-700">Registration Status</label><select wire:model.defer="is_active" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select></div>
                        </div>

                        {{-- Baris 6: Form Registrasi --}}
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">Registration Form</label>
                            <select wire:model.defer="inquiry_form_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                <option value="">-- No Custom Form --</option>
                                @foreach($allForms as $form)<option value="{{ $form->id }}">{{ $form->name }}</option>@endforeach
                            </select>
                        </div>

                        {{-- Template Email Konfirmasi --}}
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">Select a confirmation email template</label>
                            <select wire:model.defer="confirmation_template_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                <option value="">-- Do Not Send Confirmation Email --</option>
                                @foreach($availableTemplates as $template)
                                <option value="{{ $template->id }}">{{ $template->subject }}</option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Pilih email template eticket yang akan dikirim otomatis setelah pendaftaran berhasil. Kosongkan untuk tidak mengirim email.</p>
                        </div>

                        {{-- Baris 7: Deskripsi --}}
                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div wire:ignore><label class="block text-sm font-medium text-gray-700">Description (EN)</label><x-ckeditor wire:model.defer="description_en" id="description_en"></x-ckeditor></div>
                            <div wire:ignore><label class="block text-sm font-medium text-gray-700">Description (ID)</label><x-ckeditor wire:model.defer="description_id" id="description_id"></x-ckeditor></div>
                        </div>

                        {{-- Baris 8: Banner --}}
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700">Event Banner</label>
                            <input type="file" wire:model="banner" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            <div wire:loading wire:target="banner">Uploading...</div>

                            {{-- Tampilkan preview banner --}}
                            @if ($banner)
                            <img src="{{ $banner->temporaryUrl() }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @elseif ($existingBannerUrl)
                            <img src="{{ $existingBannerUrl }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @endif
                            @error('banner') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        {{-- ====================================================== --}}
                        {{-- BAGIAN BARU: KONFIGURASI FIELD TAMBAHAN --}}
                        {{-- ====================================================== --}}
                        <div class="mt-6 border-t pt-4">
                            <h4 class="text-md font-medium text-gray-900">Konfigurasi Field Tambahan</h4>
                            <p class="text-sm text-gray-500 mb-4">Aktifkan field pendaftaran tambahan yang dibutuhkan untuk event ini.</p>

                            <div class="space-y-4">
                                {{-- Nama Instansi --}}
                                <div class="flex items-start p-3 bg-gray-50 rounded-md border">
                                    <div class="flex items-center h-5"><input type="checkbox" wire:model.live="fieldConfig.nama_instansi.active" class="h-4 w-4 text-blue-600 border-gray-300 rounded"></div>
                                    <div class="ml-3 text-sm flex-grow">
                                        <label class="font-medium text-gray-700">Nama Instansi</label>
                                        @if($fieldConfig['nama_instansi']['active'])
                                        <div class="mt-2 flex items-center">
                                            <input type="checkbox" wire:model="fieldConfig.nama_instansi.required" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                            <label class="ml-2 text-gray-600">Wajib diisi</label>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Tipe Instansi --}}
                                <div class="flex items-start p-3 bg-gray-50 rounded-md border">
                                    <div class="flex items-center h-5"><input type="checkbox" wire:model.live="fieldConfig.tipe_instansi.active" class="h-4 w-4 text-blue-600 border-gray-300 rounded"></div>
                                    <div class="ml-3 text-sm flex-grow">
                                        <label class="font-medium text-gray-700">Tipe Instansi</label>
                                        @if($fieldConfig['tipe_instansi']['active'])
                                        <div class="mt-2">
                                            <div class="flex items-center mb-2">
                                                <input type="checkbox" wire:model="fieldConfig.tipe_instansi.required" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                                <label class="ml-2 text-gray-600">Wajib diisi</label>
                                            </div>
                                            <label class="text-xs text-gray-500">Pilihan Dropdown (pisahkan dengan koma)</label>
                                            <input type="text" wire:model.defer="fieldConfig.tipe_instansi.options" placeholder="Pemerintahan, Swasta, Akademisi, LSM" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                            <p class="text-xs text-gray-500 mt-1">Pilihan "Others" akan ditambahkan secara otomatis.</p>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Jabatan --}}
                                <div class="flex items-start p-3 bg-gray-50 rounded-md border">
                                    <div class="flex items-center h-5"><input type="checkbox" wire:model.live="fieldConfig.jabatan.active" class="h-4 w-4 text-blue-600 border-gray-300 rounded"></div>
                                    <div class="ml-3 text-sm flex-grow">
                                        <label class="font-medium text-gray-700">Jabatan</label>
                                        @if($fieldConfig['jabatan']['active'])
                                        <div class="mt-2 flex items-center">
                                            <input type="checkbox" wire:model="fieldConfig.jabatan.required" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                            <label class="ml-2 text-gray-600">Wajib diisi</label>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Alamat --}}
                                <div class="flex items-start p-3 bg-gray-50 rounded-md border">
                                    <div class="flex items-center h-5"><input type="checkbox" wire:model.live="fieldConfig.alamat.active" class="h-4 w-4 text-blue-600 border-gray-300 rounded"></div>
                                    <div class="ml-3 text-sm flex-grow">
                                        <label class="font-medium text-gray-700">Alamat</label>
                                        @if($fieldConfig['alamat']['active'])
                                        <div class="mt-2 flex items-center">
                                            <input type="checkbox" wire:model="fieldConfig.alamat.required" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                            <label class="ml-2 text-gray-600">Wajib diisi</label>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- Tanda Tangan --}}
                                <div class="flex items-start p-3 bg-gray-50 rounded-md border">
                                    <div class="flex items-center h-5"><input type="checkbox" wire:model.live="fieldConfig.tanda_tangan.active" class="h-4 w-4 text-blue-600 border-gray-300 rounded"></div>
                                    <div class="ml-3 text-sm flex-grow">
                                        <label class="font-medium text-gray-700">Tanda Tangan</label>
                                        @if($fieldConfig['tanda_tangan']['active'])
                                        <div class="mt-2 flex items-center">
                                            <input type="checkbox" wire:model="fieldConfig.tanda_tangan.required" class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                            <label class="ml-2 text-gray-600">Wajib diisi</label>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Baris 9: Personnel (Speakers & Moderators) --}}
                        <div class="mt-6 border-t pt-4">
                            <h4 class="text-md font-medium text-gray-900">Personnel</h4>
                            {{-- Speaker Section --}}
                            <div class="mt-2 p-4 border rounded-md">
                                <h5 class="font-semibold">Speakers</h5>
                                <div class="space-y-4 mt-2">
                                    @foreach($personnel['speakers'] as $index => $speaker)
                                    <div class="p-3 bg-gray-50 rounded-md border" wire:key="speaker-{{ $index }}">
                                        <div class="flex space-x-3">
                                            {{-- Foto --}}
                                            <div class="w-1/4">
                                                @if(!empty($speaker['photo']) && is_object($speaker['photo']))
                                                <img src="{{ $speaker['photo']->temporaryUrl() }}" class="w-20 h-20 rounded-full object-cover">
                                                @elseif(!empty($speaker['photo_url']))
                                                <img src="{{ $speaker['photo_url'] }}" class="w-20 h-20 rounded-full object-cover">
                                                @endif
                                                <input type="file" wire:model="personnel.speakers.{{ $index }}.photo" class="text-xs mt-2">
                                            </div>
                                            {{-- Nama & Instansi --}}
                                            <div class="flex-grow space-y-2">
                                                <input type="text" wire:model="personnel.speakers.{{ $index }}.name" placeholder="Name" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                <input type="text" wire:model="personnel.speakers.{{ $index }}.organization" placeholder="Organization" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                            </div>
                                            <button type="button" wire:click="removePersonnel('speakers', {{ $index }})" class="text-red-500">Remove</button>
                                        </div>
                                        {{-- Sosial Media --}}
                                        <div class="mt-3 pl-4 border-l-2">
                                            @foreach($speaker['social_links'] as $linkIndex => $link)
                                            <div class="flex items-center space-x-2 mb-2" wire:key="speaker-{{ $index }}-link-{{ $linkIndex }}">
                                                @if(!empty($link['favicon']))
                                                <img src="{{ $link['favicon'] }}" class="w-4 h-4">
                                                @endif
                                                <input type="url" wire:model.live.debounce.500ms="personnel.speakers.{{ $index }}.social_links.{{ $linkIndex }}.url" placeholder="https://linkedin.com/in/..." class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                <button type="button" wire:click="removeSocialLink('speakers', {{ $index }}, {{ $linkIndex }})" class="text-red-500 text-xs">X</button>
                                            </div>
                                            @endforeach
                                            <button type="button" wire:click="addSocialLink('speakers', {{ $index }})" class="text-xs text-blue-600">+ Add Social Link</button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" wire:click="addPersonnel('speakers')" class="mt-2 text-sm text-blue-600">+ Add Speaker</button>
                            </div>
                            {{-- Moderator Section --}}
                            <div class="mt-4 p-4 border rounded-md">
                                <h5 class="font-semibold">Moderators</h5>
                                <div class="space-y-4 mt-2">
                                    @foreach($personnel['moderators'] as $index => $moderator)
                                    <div class="p-3 bg-gray-50 rounded-md border" wire:key="moderator-{{ $index }}">
                                        <div class="flex space-x-3">
                                            {{-- Foto --}}
                                            <div class="w-1/4">
                                                @if(!empty($moderator['photo']) && is_object($moderator['photo']))
                                                <img src="{{ $moderator['photo']->temporaryUrl() }}" class="w-20 h-20 rounded-full object-cover">
                                                @elseif(!empty($moderator['photo_url']))
                                                <img src="{{ $moderator['photo_url'] }}" class="w-20 h-20 rounded-full object-cover">
                                                @endif
                                                <input type="file" wire:model="personnel.moderators.{{ $index }}.photo" class="text-xs mt-2">
                                            </div>
                                            {{-- Nama & Instansi --}}
                                            <div class="flex-grow space-y-2">
                                                <input type="text" wire:model="personnel.moderators.{{ $index }}.name" placeholder="Name" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                                <input type="text" wire:model="personnel.moderators.{{ $index }}.organization" placeholder="Organization" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                            </div>
                                            <button type="button" wire:click="removePersonnel('moderators', {{ $index }})" class="text-red-500">Remove</button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" wire:click="addPersonnel('moderators')" class="mt-2 text-sm text-blue-600">+ Add Moderator</button>
                            </div>
                        </div>

                        {{-- Baris 10: Sponsors --}}
                        <div class="mt-6 border-t pt-4">
                            <h4 class="text-md font-medium text-gray-900">Sponsors</h4>
                            @foreach(['platinum', 'gold', 'silver'] as $tier)
                            <div class="mt-2 p-4 border rounded-md">
                                <h5 class="font-semibold capitalize">{{ $tier }} Sponsors</h5>
                                <div class="space-y-4 mt-2">
                                    @foreach($sponsors[$tier] as $index => $sponsor)
                                    <div class="flex items-center space-x-3" wire:key="sponsor-{{ $tier }}-{{ $index }}">
                                        <div class="w-1/4">
                                            @if(!empty($sponsor['logo']) && is_object($sponsor['logo']))
                                            <img src="{{ $sponsor['logo']->temporaryUrl() }}" class="w-24 h-auto">
                                            @elseif(!empty($sponsor['logo_url']))
                                            <img src="{{ $sponsor['logo_url'] }}" class="w-24 h-auto">
                                            @endif
                                            <input type="file" wire:model="sponsors.{{ $tier }}.{{ $index }}.logo" class="text-xs mt-2">
                                        </div>
                                        <div class="flex-grow"><input type="url" wire:model="sponsors.{{ $tier }}.{{ $index }}.link" placeholder="https://sponsor.com" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></div>
                                        <button type="button" wire:click="removeSponsor('{{ $tier }}', {{ $index }})" class="text-red-500">Remove</button>
                                    </div>
                                    @endforeach
                                </div>
                                <button type="button" wire:click="addSponsor('{{ $tier }}')" class="mt-2 text-sm text-blue-600">+ Add {{ ucfirst($tier) }} Sponsor</button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" ...>Save</button>
                        <button type="button" wire:click="closeModal()" ...>Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif


</div>

@push('scripts')
<script>
    document.addEventListener('livewire:init', () => {
        Livewire.on('load-content-to-editors', (data) => {
            // Log 1: Memastikan event diterima
            console.log('Event "load-content-to-editors" DITERIMA.', data);

            setTimeout(function() {
                let editor_en = tinymce.get('description_en');
                let editor_id = tinymce.get('description_id');

                // Log 2: Memeriksa apakah editor ditemukan
                console.log('Mencari editor EN:', editor_en);
                console.log('Mencari editor ID:', editor_id);

                if (editor_en && editor_id) {
                    editor_en.setContent(data.description_en);
                    editor_id.setContent(data.description_id);
                    // Log 3: Konfirmasi bahwa konten sudah diatur
                    console.log('Konten BERHASIL diatur ke kedua editor.');
                } else {
                    console.error('GAGAL: Satu atau kedua editor tidak ditemukan.');
                }
            }, 200); // Timeout dinaikkan sedikit menjadi 200ms
        });
    });
</script>
@endpush