<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrants for: <span class="font-bold">{{ $event->name }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Pesan Sukses --}}
            @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
            @endif

            {{-- Form Email Broadcast --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Send Email Broadcast</h3>

                    @if($templates->isNotEmpty())
                    <div class="mb-4 pb-4 border-b">
                        <p class="text-sm font-medium text-gray-700">Load a Template:</p>
                        <div class="flex flex-wrap gap-2 mt-2">
                            @foreach($templates as $template)
                            <div class="flex items-center bg-gray-200 rounded-full text-sm">
                                <button type="button" wire:click="loadTemplate({{ $template->id }})"
                                    class="px-3 py-1 text-gray-800 hover:bg-gray-300 rounded-l-full transition-colors">
                                    {{ $template->subject }}
                                </button>
                                <button type="button" wire:click="deleteTemplate({{ $template->id }})"
                                    wire:confirm="Are you sure you want to delete the '{{ $template->subject }}' template?"
                                    class="px-2 py-1 text-red-600 hover:bg-red-200 hover:text-red-800 rounded-r-full transition-colors">
                                    &times;
                                </button>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- BARU: Notifikasi jumlah pendaftar yang dipilih --}}
                    @if(count($selectedRegistrants) > 0)
                    <div class="bg-blue-100 text-blue-800 p-3 rounded text-sm mb-4 border border-blue-200">
                        {{ count($selectedRegistrants) }} registrant(s) selected.
                    </div>
                    @endif

                    {{-- Notifikasi sukses dari session --}}
                    @if (session()->has('message'))
                    <div class="bg-green-100 text-green-800 p-3 rounded text-sm mb-4 border border-green-200">
                        {{ session('message') }}
                    </div>
                    @endif

                    {{-- Form broadcast tidak lagi menggunakan form submit, tapi wire:click --}}
                    <div class="space-y-4">


                        <div>
                            <label for="broadcastSubject" class="block text-sm font-medium text-gray-700">Subject</label>
                            <input type="text" wire:model.defer="broadcastSubject" id="broadcastSubject" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('broadcastSubject') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>


                        <div>
                            <label for="broadcastContent" class="block text-sm font-medium text-gray-700">Message</label>
                            <x-ckeditor wire:model.defer="broadcastContent" id="broadcastContent"></x-ckeditor>
                            @error('broadcastContent') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div class="mt-2 text-xs text-gray-500 bg-gray-50 p-3 rounded-md border">
                            <p class="font-semibold mb-2">You can use these placeholders (click to copy):</p>

                            {{-- PERUBAHAN 1: Menambah kelas 'space-y-2' untuk memberi jarak --}}
                            <ul class="list-none space-y-2">
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[nama_peserta]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Participant's name</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[nama_event]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Event's name</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[link_event_detail]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Link to the event detail page</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[nama_instansi]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Participant's institution name</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[jabatan]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Participant's job title</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[tombol_aksi]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Smart button (E-Ticket / Join Online)</span>
                                </li>

                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[tombol_aksi]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Smart button (E-Ticket / Join Online)</span>
                                </li>

                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[link_sertifikat]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Certificate download link (Admin only)</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[link_e_tiket]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- E-Ticket (QR Code) link</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[link_check_in]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Manual check-in link</span>
                                </li>
                                <li>
                                    <code class="copyable-placeholder cursor-pointer bg-gray-200 text-gray-800 rounded px-1 py-0.5">[link_feedback]</code>
                                    <span class="copy-feedback text-green-600 font-semibold ml-2 hidden">Copied!</span>
                                    <span class="text-gray-600">- Feedback form link</span>
                                </li>
                            </ul>
                        </div>

                        {{-- BARU: Notifikasi error jika tidak ada yg dipilih --}}
                        @error('selectedRegistrants') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        <div>
                            <button type="button" wire:click="sendBroadcast" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                {{-- DIUBAH: Teks Tombol --}}
                                Send to Selected Registrants
                            </button>

                            <button type="button" wire:click="saveTemplate" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 ml-2">
                                Save as Template
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabel Daftar Pendaftar --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Registrant List</h3>
                    <div class="mb-4">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div>
                        <button wire:click="export" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            Export All to Excel
                        </button>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                {{-- BARU: Kolom header untuk checkbox "Select All" --}}
                                <th class="px-6 py-3">
                                    <input type="checkbox" wire:model="selectAll" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Participant Details</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registered At</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Check-in Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($registrants as $registration)
                            <tr>
                                {{-- BARU: Kolom body untuk checkbox per pendaftar --}}
                                <td class="px-6 py-4">
                                    <input type="checkbox" wire:model="selectedRegistrants" value="{{ $registration->id }}" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                                </td>
                                <td class="px-6 py-4 whitespace-normal">
                                    <div class="font-bold text-sm text-gray-900">{{ $registration->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $registration->email }}</div>
                                    <div class="text-sm text-gray-500">{{ $registration->phone_number }}</div>
                                    @if(is_array($registration->data) && !empty($registration->data))
                                    <div class="mt-2 pt-2 border-t border-gray-200">
                                        @foreach($registration->data as $key => $value)
                                        <div class="text-xs text-gray-600">
                                            <span class="font-semibold">{{ \Illuminate\Support\Str::title(str_replace('_', ' ', $key)) }}:</span>
                                            <span>{{ is_array($value) ? implode(', ', $value) : $value }}</span>
                                        </div>
                                        @endforeach
                                    </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">{{ $registration->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($registration->checked_in_at)
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Checked-in</span>
                                    @else
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Not Yet</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button wire:click="toggleCheckIn({{ $registration->id }})" class="font-medium px-3 py-1 text-xs rounded-full {{ $registration->checked_in_at ? 'bg-yellow-200 text-yellow-800 hover:bg-yellow-300' : 'bg-green-200 text-green-800 hover:bg-green-300' }}">
                                        {{ $registration->checked_in_at ? 'Undo Check-in' : 'Check In' }}
                                    </button>
                                    <a href="{{ route('tickets.qrcode', $registration->uuid) }}" target="_blank" class="text-blue-600 hover:text-blue-900 ml-2">View QR</a>
                                    <a href="{{ route('admin.certificate.download', $registration) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900 ml-2">Download</a>


                                    @if($event->is_feedback_active)

                                    {{-- Kondisi yang sudah ada sebelumnya --}}
                                    @if($registration->checked_in_at)
                                    @if($registration->feedback_email_sent_at)
                                    <span class="ml-2 inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-gray-200 text-gray-700" title="Sent at: {{ $registration->feedback_email_sent_at->format('d M Y, H:i') }}">
                                        Feedback Sent
                                    </span>
                                    @else
                                    <button wire:click="sendFeedbackLink({{ $registration->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="sendFeedbackLink({{ $registration->id }})"
                                        class="ml-2 font-medium px-3 py-1 text-xs rounded-full bg-blue-200 text-blue-800 hover:bg-blue-300 disabled:opacity-50">
                                        Send Feedback
                                    </button>
                                    @endif
                                    @endif

                                    @endif
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                    No one has registered for this event yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $registrants->links() }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>




{{-- PERUBAHAN 2: Menambahkan Javascript untuk fungsi copy-paste --}}
@script
<script>
    document.addEventListener('click', function(event) {
        // Cek apakah elemen yang diklik (atau parent-nya) memiliki kelas 'copyable-placeholder'
        const codeEl = event.target.closest('.copyable-placeholder');

        // Jika tidak, hentikan eksekusi. Ini bukan klik yang kita inginkan.
        if (!codeEl) {
            return;
        }

        // Ambil teks dari elemen <code>
        const textToCopy = codeEl.innerText;

        // Gunakan Clipboard API untuk menyalin teks
        navigator.clipboard.writeText(textToCopy).then(() => {
            const feedbackEl = codeEl.nextElementSibling;

            // Sembunyikan dulu SEMUA pesan "Copied!" lainnya agar tidak ada yang tumpang tindih
            document.querySelectorAll('.copy-feedback').forEach(el => {
                el.classList.add('hidden');
            });

            // Tampilkan pesan "Copied!" untuk elemen yang baru saja di-klik
            feedbackEl.classList.remove('hidden');

            // Sembunyikan lagi setelah 2 detik
            setTimeout(() => {
                feedbackEl.classList.add('hidden');
            }, 2000);
        }).catch(err => {
            // Tampilkan error di console jika penyalinan gagal (misal: di browser yang tidak aman)
            console.error('Failed to copy text: ', err);
        });
    });
</script>
@endscript

@script
<script>
    // Inisialisasi editor saat komponen dimuat
    const editor = ClassicEditor
        .create(document.querySelector('#broadcastContent'))
        .then(editor => {
            // Saat editor siap, set datanya dengan nilai awal dari Livewire
            editor.setData(@this.get('broadcastContent'));

            // Dengarkan perubahan di editor dan update properti Livewire
            editor.model.document.on('change:data', () => {
                @this.set('broadcastContent', editor.getData());
            });

            // Dengarkan event 'template-loaded' dari Livewire
            Livewire.on('template-loaded', (event) => {
                // Set konten editor dengan data dari template yang di-load
                editor.setData(event.detail.content);
            });
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endscript