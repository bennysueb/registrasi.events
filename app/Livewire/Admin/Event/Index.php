<?php

namespace App\Livewire\Admin\Event;

use App\Models\Event;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use App\Models\InquiryForm;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\FeedbackForm;
use App\Models\EventEmailTemplate;

class Index extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $theme_en, $theme_id;
    public array $personnel = [];
    public array $sponsors = [];

    // Properti untuk form
    public $banner;
    public $existingBannerUrl;
    public $search = '';
    public $event_id;
    public $name_en, $name_id, $slug;
    public $description_en, $description_id;
    public $start_date, $end_date;
    public $venue_en, $venue_id;
    public $quota = 0;
    public $is_active = '0';
    public $status = 'upcoming';

    // Properti untuk UI
    public $showModal = false;
    public $isEditMode = false;

    public $inquiry_form_id = null;
    public $allForms;
    public $fieldConfig = [];

    // Properti untuk menampung template yang dipilih
    public $confirmation_template_id = null;
    // Properti untuk menampung daftar template yang tersedia untuk dropdown
    public $availableTemplates = [];

    // ===== BAGIAN BARU UNTUK EVENT ONLINE =====
    public $type = 'offline'; // 'offline' atau 'online'
    public $platform; // e.g., 'Zoom Meeting', 'Google Meet', 'Lainnya...'
    public $meeting_link;
    public array $meeting_info = []; // Untuk menyimpan data terstruktur

    // Properti untuk Feedback
    public $showFeedbackModal = false;
    public $selectedEventIdForFeedback = null;
    public $feedback_form_id_to_assign = null;
    public $allFeedbackForms;

    // Fungsi untuk inisialisasi/reset konfigurasi field
    private function initializeFieldConfig()
    {
        $this->fieldConfig = [
            'nama_instansi' => ['active' => false, 'required' => false],
            'tipe_instansi' => ['active' => false, 'required' => false, 'options' => ''],
            'jabatan'       => ['active' => false, 'required' => false],
            'alamat'        => ['active' => false, 'required' => false],
            'tanda_tangan'  => ['active' => false, 'required' => false],
        ];
    }

    public function mount()
    {
        // Muat semua form kustom yang tersedia
        $this->allForms = InquiryForm::all();
        $this->initializeFieldConfig();
        $this->resetDynamicProperties();
        $this->allFeedbackForms = FeedbackForm::all();
    }


    private function resetDynamicProperties()
    {
        $this->personnel = ['speakers' => [], 'moderators' => []];
        $this->sponsors = ['platinum' => [], 'gold' => [], 'silver' => []];
    }

    // ===== METHOD BARU: Lifecycle Hook untuk form interaktif =====
    public function updatedType($value)
    {
        // Jika user kembali memilih 'offline', kosongkan data online
        if ($value === 'offline') {
            $this->platform = null;
            $this->meeting_link = '';
            $this->meeting_info = [];
        }
    }

    public function updatedPlatform($value)
    {
        // Reset meeting_info setiap kali platform diganti
        $this->meeting_info = [];
        if ($value === 'Zoom Meeting') {
            $this->meeting_info = ['meeting_id' => '', 'passcode' => ''];
        } elseif ($value === 'Lainnya...') {
            $this->meeting_info = ['platform_name' => '', 'instructions' => ''];
        }
    }


    // Method untuk mengelola Personnel (Speakers/Moderators)
    public function addPersonnel($type) // $type akan berisi 'speakers' atau 'moderators'
    {
        $this->personnel[$type][] = ['name' => '', 'organization' => '', 'photo' => null, 'photo_url' => '', 'social_links' => []];
    }

    public function removePersonnel($type, $index)
    {
        unset($this->personnel[$type][$index]);
        $this->personnel[$type] = array_values($this->personnel[$type]);
    }

    public function addSocialLink($type, $personnelIndex)
    {
        $this->personnel[$type][$personnelIndex]['social_links'][] = ['url' => '', 'favicon' => ''];
    }

    public function removeSocialLink($type, $personnelIndex, $linkIndex)
    {
        unset($this->personnel[$type][$personnelIndex]['social_links'][$linkIndex]);
        $this->personnel[$type][$personnelIndex]['social_links'] = array_values($this->personnel[$type][$personnelIndex]['social_links']);
    }

    public function updatedPersonnel($value, $key)
    {
        // Ambil favicon secara otomatis saat URL sosmed diisi
        $parts = explode('.', $key);
        // Cek jika yang diubah adalah URL sosial media
        if (count($parts) === 4 && $parts[3] === 'url') {
            $type = $parts[1];
            $personnelIndex = $parts[2];
            try {
                $domain = parse_url($value, PHP_URL_HOST);
                if ($domain) {
                    $this->personnel[$type][$personnelIndex]['social_links'][$parts[3]]['favicon'] = 'https://www.google.com/s2/favicons?domain=' . $domain . '&sz=32';
                }
            } catch (\Exception $e) {
                // Abaikan jika URL tidak valid
            }
        }
    }

    // Method BARU untuk mengelola Sponsors
    public function addSponsor($tier)
    {
        $this->sponsors[$tier][] = ['name' => '', 'link' => '', 'logo' => null, 'logo_url' => ''];
    }
    public function removeSponsor($tier, $index)
    {
        unset($this->sponsors[$tier][$index]);
        $this->sponsors[$tier] = array_values($this->sponsors[$tier]);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Mengubah status aktif/non-aktif fitur feedback untuk sebuah event.
     */
    public function toggleFeedbackStatus($eventId)
    {
        $event = Event::findOrFail($eventId);
        $event->is_feedback_active = !$event->is_feedback_active;
        $event->save();
        session()->flash('message', 'Feedback status for "' . $event->name . '" has been updated.');
    }

    /**
     * Membuka modal untuk memilih form feedback.
     */
    public function openFeedbackFormModal($eventId)
    {
        $this->selectedEventIdForFeedback = $eventId;
        $event = Event::findOrFail($eventId);
        // Isi dropdown dengan form yang sudah terpilih sebelumnya (jika ada)
        $this->feedback_form_id_to_assign = $event->feedback_form_id;
        $this->showFeedbackModal = true;
    }

    /**
     * Menutup modal pemilihan form.
     */
    public function closeFeedbackFormModal()
    {
        $this->showFeedbackModal = false;
        $this->reset(['selectedEventIdForFeedback', 'feedback_form_id_to_assign']);
    }

    /**
     * Menyimpan form feedback yang dipilih dari modal ke event.
     */
    public function assignFeedbackForm()
    {
        $this->validate(['feedback_form_id_to_assign' => 'required|exists:feedback_forms,id']);

        $event = Event::findOrFail($this->selectedEventIdForFeedback);
        $event->update([
            'feedback_form_id' => $this->feedback_form_id_to_assign
        ]);

        $this->closeFeedbackFormModal();
        session()->flash('message', 'Feedback form has been successfully assigned.');
    }

    public function render()
    {
        $events = Event::withCount('registrations')->with('feedbackForm')
            ->where(function ($query) {
                // Ubah kata kunci pencarian menjadi huruf kecil
                $searchTerm = '%' . strtolower($this->search) . '%';

                // Gunakan whereRaw untuk membandingkan dalam huruf kecil
                $query->whereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.en"))) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(JSON_UNQUOTE(JSON_EXTRACT(name, "$.id"))) LIKE ?', [$searchTerm]);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.event.index', ['events' => $events])
            ->layout('layouts.app');
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->availableTemplates = EventEmailTemplate::whereNull('event_id')->get();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $event = Event::findOrFail($id);
        $this->event_id = $event->id;
        $this->name_en = $event->getTranslation('name', 'en');
        $this->name_id = $event->getTranslation('name', 'id');
        $this->slug = $event->slug;
        $this->description_en = $event->getTranslation('description', 'en');
        $this->description_id = $event->getTranslation('description', 'id');
        $this->start_date = $event->start_date->format('Y-m-d\TH:i');
        $this->end_date = $event->end_date->format('Y-m-d\TH:i');
        $this->quota = $event->quota;
        $this->is_active = $event->is_active ? '1' : '0';
        $this->status = $event->status;
        $this->inquiry_form_id = $event->inquiry_form_id;
        $this->existingBannerUrl = $event->getFirstMediaUrl('default', 'card-banner');
        $this->theme_en = $event->getTranslation('theme', 'en');
        $this->theme_id = $event->getTranslation('theme', 'id');
        $this->personnel = $event->personnel ?? ['speakers' => [], 'moderators' => []];
        $this->sponsors = $event->sponsors ?? ['platinum' => [], 'gold' => [], 'silver' => []];
        $this->fieldConfig = array_merge($this->fieldConfig, $event->field_config ?? []);
        $this->availableTemplates = EventEmailTemplate::where('event_id', $event->id)
            ->orWhereNull('event_id')
            ->get();
        $this->confirmation_template_id = $event->confirmation_template_id;


        // DIUBAH: Mengisi data event offline/online
        $this->type = $event->type;
        // Selalu isi data offline jika eventnya offline atau hybrid
        if ($event->type === 'offline' || $event->type === 'hybrid') {
            $this->venue_en = $event->getTranslation('venue', 'en');
            $this->venue_id = $event->getTranslation('venue', 'id');
        }
        // Selalu isi data online jika eventnya online atau hybrid
        if ($event->type === 'online' || $event->type === 'hybrid') {
            $this->platform = $event->platform;
            $this->meeting_link = $event->meeting_link;
            $this->meeting_info = $event->meeting_info ?? [];
        }

        $this->isEditMode = true;
        $this->showModal = true;
        $this->dispatch('load-content-to-editors', description_en: $this->description_en, description_id: $this->description_id);
    }

    public function save()
    {
        $this->validate([
            'name_en' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'banner' => 'nullable|image|max:2048',
            'type' => 'required|in:offline,online,hybrid', // Validasi tipe event

        ]);

        // Proses upload foto untuk personnel
        foreach ($this->personnel as $type => $people) {
            foreach ($people as $index => $person) {
                if (!empty($person['photo']) && is_object($person['photo'])) {
                    $path = $person['photo']->store('photos', 'public');
                    $this->personnel[$type][$index]['photo_url'] = Storage::url($path);
                }
                unset($this->personnel[$type][$index]['photo']);
            }
        }

        // Proses upload logo sponsor
        foreach ($this->sponsors as $tier => $sponsorsInTier) {
            foreach ($sponsorsInTier as $index => $sponsor) {
                if (!empty($sponsor['logo']) && is_object($sponsor['logo'])) {
                    $path = $sponsor['logo']->store('logos', 'public');
                    $this->sponsors[$tier][$index]['logo_url'] = Storage::url($path);
                }
                unset($this->sponsors[$tier][$index]['logo']);
            }
        }

        $inquiryFormId = $this->inquiry_form_id === '' ? null : $this->inquiry_form_id;

        // Menyiapkan data untuk disimpan
        $data = [
            'name' => ['en' => $this->name_en, 'id' => $this->name_id],
            'slug' => Str::slug($this->name_en),
            'description' => ['en' => $this->description_en, 'id' => $this->description_id],
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'quota' => $this->quota,
            'is_active' => (bool)$this->is_active,
            'status' => $this->status,
            'inquiry_form_id' => $inquiryFormId,
            'theme' => ['en' => $this->theme_en, 'id' => $this->theme_id],
            'personnel' => $this->personnel,
            'sponsors' => $this->sponsors,
            'field_config' => $this->fieldConfig,
            'type' => $this->type, // Menyimpan tipe event
            'confirmation_template_id' => $this->confirmation_template_id,
        ];

        // ===== Logika penyimpanan untuk HYBRID =====
        // Atur data offline
        if ($this->type === 'offline' || $this->type === 'hybrid') {
            $data['venue'] = ['en' => $this->venue_en, 'id' => $this->venue_id];
        } else {
            $data['venue'] = null;
        }

        // Atur data online
        if ($this->type === 'online' || $this->type === 'hybrid') {
            $data['platform'] = $this->platform;
            $data['meeting_link'] = $this->meeting_link;
            $data['meeting_info'] = $this->meeting_info;
        } else {
            $data['platform'] = null;
            $data['meeting_link'] = null;
            $data['meeting_info'] = null;
        }


        if ($this->isEditMode) {
            $event = Event::findOrFail($this->event_id);
            $event->update($data);
        } else {
            $event = Event::create($data);
        }

        if ($this->banner) {
            $event->clearMediaCollection();
            $event->addMedia($this->banner->getRealPath())
                ->usingName($this->banner->getClientOriginalName())
                ->toMediaCollection();
        }

        $this->closeModal();
        session()->flash('message', 'Event successfully saved.');
    }

    public function delete($id)
    {
        Event::findOrFail($id)->delete();
        session()->flash('message', 'Event successfully deleted.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->event_id = null;
        $this->name_en = '';
        $this->name_id = '';
        $this->slug = '';
        $this->description_en = '';
        $this->description_id = '';
        $this->start_date = '';
        $this->end_date = '';
        $this->venue_en = '';
        $this->venue_id = '';
        $this->quota = 0;
        $this->is_active = '0';
        $this->banner = null;
        $this->existingBannerUrl = null;
        $this->theme_en = '';
        $this->theme_id = '';
        $this->personnel_json = '';
        $this->sponsors_json = '';
        $this->initializeFieldConfig();
        $this->status = 'upcoming';

        $this->confirmation_template_id = null;
        $this->availableTemplates = [];

        $this->type = 'offline';
        $this->platform = null;
        $this->meeting_link = '';
        $this->meeting_info = [];
    }
}
