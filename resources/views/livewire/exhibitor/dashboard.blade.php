<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Exhibitor Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-2xl font-bold">Selamat datang, {{ $user->name }}!</h3>
                    <p class="text-gray-600">Anda login sebagai perwakilan dari **{{ $user->nama_instansi }}**.</p>

                    <div class="mt-8 text-center">
                        <h4 class="text-lg font-semibold">Your Booth QR Code</h4>
                        <p class="text-sm text-gray-500 mb-4">Minta peserta untuk men-scan kode ini.</p>
                        <div class="flex justify-center p-4 border rounded-lg">
                            {{-- Menampilkan gambar QR Code --}}
                            {!! $qrCode !!}
                        </div>
                    </div>

                    <div class="mt-12">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-xl font-bold">Daftar Peserta yang Telah Melakukan Scan</h4>
                            {{-- Tombol ekspor bisa kita tambahkan di sini nanti --}}
                        </div>

                        {{-- Tabel Daftar Peserta --}}
                        <div class="overflow-x-auto bg-white rounded-lg shadow">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instansi & Jabatan</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alamat</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($attendees as $attendee)
                                    <tr wire:key="{{ $attendee->id }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $attendee->name }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $attendee->email }}</div>
                                            <div class="text-sm text-gray-500">{{ $attendee->phone_number }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">{{ $attendee->nama_instansi }}</div>
                                            <div class="text-sm text-gray-500">{{ $attendee->jabatan }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-600">{{ $attendee->alamat }}</div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                            Belum ada data peserta yang melakukan scan.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            {{ $attendees->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>