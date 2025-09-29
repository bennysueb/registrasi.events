<?php

namespace App\Mail;

use App\Models\EventEmailTemplate;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use stdClass;

class GlobalBroadcastMail extends Mailable
{
    use Queueable, SerializesModels;

    public EventEmailTemplate $template;
    public object $recipient;

    /**
     * Buat instance pesan baru.
     * Menerima template dan objek penerima (cukup nama & email).
     */
    public function __construct(EventEmailTemplate $template, object $recipient)
    {
        $this->template = $template;
        $this->recipient = $recipient;
    }

    public function envelope(): Envelope
    {
        $processedSubject = $this->processPlaceholders($this->template->subject);
        return new Envelope(subject: $processedSubject);
    }

    public function content(): Content
    {
        $processedContent = $this->processPlaceholders($this->template->content);

        return new Content(
            view: 'emails.layouts.broadcast',
            with: [
                'subject' => $this->template->subject,
                'bannerPath' => $this->template->banner_path,
                'content' => $processedContent,
            ],
        );
    }

    private function processPlaceholders(string $text): string
    {
        $placeholders = [
            '{{ nama_peserta }}' => $this->recipient->name,
            '{{ app_name }}' => config('app.name'),
            // Tambahkan placeholder global lain di sini jika perlu
        ];

        // Hapus placeholder spesifik event agar tidak muncul di email
        $eventSpecificPlaceholders = [
            '[tanggal_acara]',
            '[info_acara_online]',
            '[info_lokasi_offline]',
            '[gambar_qr_code]',
            '[tombol_lihat_tiket]',
        ];

        $text = str_replace(array_keys($placeholders), array_values($placeholders), $text);
        $text = str_replace($eventSpecificPlaceholders, '', $text);

        return $text;
    }

    public function attachments(): array
    {
        return [];
    }
}
