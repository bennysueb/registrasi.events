<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Event Dashboard') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- Notifikasi Sukses/Error --}}
        @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
        @endif
        @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
        @endif

        {{-- Daftar Event --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($allEvents as $event)
            <div class="bg-white rounded-lg shadow-md overflow-hidden flex flex-col" wire:key="event-{{ $event->id }}">
                <img src="{{ $event->getFirstMediaUrl('default', 'card-banner') ?: 'https://via.placeholder.com/400x200' }}" alt="Event Banner" class="w-full h-40 object-cover">
                <div class="p-6 flex flex-col flex-grow">
                    <h3 class="text-lg font-bold text-gray-900">{{ $event->name }}</h3>
                    <p class="text-sm text-gray-600 mt-1">{{ $event->start_date->format('d M Y, H:i') }}</p>
                    <p class="text-sm text-gray-500 mt-2 flex-grow">{{ Str::limit($event->description, 100) }}</p>

                    <div class="mt-4 pt-4 border-t border-gray-200">
                        {{-- Tombol Cerdas (Conditional Button) --}}
                        @if(isset($myRegistrations[$event->id]))
                        @php
                        $registration = $myRegistrations[$event->id];
                        @endphp
                        <a href="{{ route('tickets.qrcode', $registration->uuid) }}" ...>
                            Lihat Tiket
                        </a>


                        @else
                        <button wire:click="joinEvent({{ $event->id }})" wire:loading.attr="disabled"
                            class="w-full px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 disabled:opacity-50">
                            Ikuti Event
                        </button>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <p class="col-span-3 text-center text-gray-500">There are no upcoming events at the moment.</p>
            @endforelse
        </div>

        {{-- Modal untuk Form Kustom --}}
        @if($showCustomFieldsModal && $eventToRegister)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50 px-4 py-6 sm:py-10">
            <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-lg">
                <h3 class="text-xl font-bold mb-2">Formulir Pendaftaran Tambahan</h3>
                <p class="text-sm text-gray-600 mb-6">Harap lengkapi informasi berikut untuk event "{{ $eventToRegister->name }}".</p>

                <form wire:submit.prevent="submitCustomFields">
                    <div class="space-y-4 max-h-96 overflow-y-auto pr-4">
                        @foreach($eventToRegister->inquiryForm->fields as $field)
                        <div>
                            <label for="field-{{ $field['name'] }}" class="block text-sm font-medium text-gray-700">
                                {{ $field['label'] }}
                                @if($field['required']) <span class="text-red-500">*</span> @endif
                            </label>

                            @switch($field['type'])
                            @case('select')
                            <select id="field-{{ $field['name'] }}"
                                wire:model="customFormData.{{ $field['name'] }}"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">Choose one...</option>
                                {{-- PERBAIKAN: Langsung gunakan $option karena isinya string --}}
                                @foreach($field['options'] as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                                @endforeach
                            </select>
                            @break

                            @case('radio')
                            <div class="mt-2 space-y-2">
                                {{-- PERBAIKAN: Langsung gunakan $option karena isinya string --}}
                                @foreach($field['options'] as $option)
                                <label class="flex items-center">
                                    <input type="radio"
                                        wire:model="customFormData.{{ $field['name'] }}"
                                        value="{{ $option }}"
                                        class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-700">{{ $option }}</span>
                                </label>
                                @endforeach
                            </div>
                            @break

                            @case('checkbox')
                            {{-- PERBAIKAN: Menangani checkbox tunggal (tanpa options) dan grup --}}
                            @if(empty($field['options']))
                            {{-- Ini untuk checkbox tunggal seperti "Saya Setuju" --}}
                            <label class="flex items-center mt-2">
                                <input type="checkbox"
                                    wire:model="customFormData.{{ $field['name'] }}"
                                    value="true"
                                    class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">Ya, saya setuju</span>
                            </label>
                            @else
                            {{-- Ini untuk checkbox grup (jika nanti ada) --}}
                            <div class="mt-2 space-y-2">
                                @foreach($field['options'] as $option)
                                <label class="flex items-center">
                                    <input type="checkbox"
                                        wire:model="customFormData.{{ $field['name'] }}"
                                        value="{{ $option }}"
                                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                                    <span class="ml-2 text-sm text-gray-700">{{ $option }}</span>
                                </label>
                                @endforeach
                            </div>
                            @endif
                            @break

                            @default
                            <input type="{{ $field['type'] }}"
                                id="field-{{ $field['name'] }}"
                                wire:model="customFormData.{{ $field['name'] }}"
                                class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                placeholder="{{ $field['placeholder'] ?? '' }}">
                            @endswitch

                            @error('customFormData.' . $field['name']) <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-8 flex justify-end space-x-4">
                        <button type="button" wire:click="$set('showCustomFieldsModal', false)" class="px-4 py-2 bg-gray-200 text-gray-800 font-semibold rounded-md hover:bg-gray-300">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif


        @if($showAttendanceTypeModal && $eventForAttendanceChoice)
        <div class="fixed inset-0 bg-gray-800 bg-opacity-75 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl p-8 w-full max-w-md">
                <h3 class="text-xl font-bold mb-4">Choose Attendance Type</h3>
                <p class="text-sm text-gray-600 mb-6">How would you like to attend the event "{{ $eventForAttendanceChoice->name }}"?</p>

                <form wire:submit.prevent="submitAttendanceType">
                    <div class="space-y-4">
                        <label for="type-online" class="flex items-center p-4 border rounded-md cursor-pointer hover:bg-gray-50">
                            <input type="radio" id="type-online" wire:model="selectedAttendanceType" value="online" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-3 text-sm font-medium text-gray-700">Attend Online</span>
                        </label>
                        <label for="type-offline" class="flex items-center p-4 border rounded-md cursor-pointer hover:bg-gray-50">
                            <input type="radio" id="type-offline" wire:model="selectedAttendanceType" value="offline" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <span class="ml-3 text-sm font-medium text-gray-700">Attend Offline (In-Person)</span>
                        </label>
                    </div>

                    <div class="mt-8 flex justify-end space-x-4">
                        <button type="button" wire:click="$set('showAttendanceTypeModal', false)" class="px-4 py-2 bg-gray-200 text-gray-800 font-semibold rounded-md hover:bg-gray-300">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700">
                            Next
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

    </div>
</div>