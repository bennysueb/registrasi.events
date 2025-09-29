<?php

namespace App\Exports;

use App\Models\Event;
use App\Models\Registration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Str;

class RegistrantsExport implements FromCollection, WithHeadings, WithMapping
{
    protected Event $event;
    protected array $dynamicHeadings = [];

    public function __construct(Event $event)
    {
        $this->event = $event;
        $this->buildDynamicHeadings();
    }

    /**
     * Menyiapkan data pendaftar untuk event ini.
     */
    public function collection()
    {
        return $this->event->registrations()->with('user')->get();
    }

    /**
     * Membuat header kolom secara dinamis.
     */
    public function headings(): array
    {
        // Header standar
        $headings = [
            'Registered At',
            'Name',
            'Email',
            'Phone Number',
            'Status',
            'Checked In At',
        ];

        // Gabungkan dengan header dinamis yang sudah kita buat
        return array_merge($headings, $this->dynamicHeadings);
    }

    /**
     * Memetakan data setiap pendaftar ke baris di Excel.
     */
    public function map($registration): array
    {
        // Data standar
        $row = [
            $registration->created_at->format('Y-m-d H:i'),
            $registration->name,
            $registration->email,
            $registration->phone_number,
            $registration->user ? 'User' : 'Guest',
            $registration->checked_in_at ? $registration->checked_in_at->format('Y-m-d H:i') : 'No',
        ];

        // Isi data untuk kolom dinamis
        foreach ($this->dynamicHeadings as $key => $label) {
            // Cek di dalam kolom 'data' (JSON)
            $row[] = $registration->data[$key] ?? '';
        }

        return $row;
    }

    /**
     * Helper method untuk membangun daftar header dinamis sekali saja.
     */
    private function buildDynamicHeadings()
    {
        $headings = [];

        // Ambil header dari field tambahan (field_config)
        if (!empty($this->event->field_config)) {
            foreach ($this->event->field_config as $name => $config) {
                if ($config['active']) {
                    $headings[Str::snake($name)] = Str::title(str_replace('_', ' ', $name));
                }
            }
        }

        // Ambil header dari field kustom (InquiryForm)
        if ($this->event->inquiryForm) {
            foreach ($this->event->inquiryForm->fields as $field) {
                // Pastikan tidak ada duplikasi
                if (!array_key_exists($field['name'], $headings)) {
                    $headings[$field['name']] = $field['label'];
                }
            }
        }

        $this->dynamicHeadings = $headings;
    }
}
