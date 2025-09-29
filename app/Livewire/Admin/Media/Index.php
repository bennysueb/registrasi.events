<?php

namespace App\Livewire\Admin\Media;

use App\Models\Album;
use Livewire\Component;
use Livewire\WithFileUploads;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Index extends Component
{
    use WithFileUploads;

    public $selectedAlbum;
    public $files = [];
    public $showAlbumModal = false;
    public $showUploadModal = false;
    public $newAlbumName = '';

    public function render()
    {
        $albums = Album::with('media')->latest()->get();
        return view('livewire.admin.media.index', ['albums' => $albums])
            ->layout('layouts.app');
    }

    public function selectAlbum($albumId)
    {
        $this->selectedAlbum = Album::findOrFail($albumId);
    }

    public function createAlbum()
    {
        $this->validate(['newAlbumName' => 'required|string|max:255']);
        Album::create(['name' => $this->newAlbumName]);
        $this->showAlbumModal = false;
        $this->newAlbumName = '';
        session()->flash('message', 'Album created successfully.');
    }

    public function deleteAlbum($id)
    {
        $album = Album::findOrFail($id);
        $album->clearMediaCollection(); // Hapus semua media terkait
        $album->delete();
        $this->selectedAlbum = null; // Reset album yang dipilih
        session()->flash('message', 'Album and its media deleted successfully.');
    }

    public function uploadFiles()
    {
        $this->validate(['files.*' => 'image|max:2048']); // Maks 2MB per file

        foreach ($this->files as $file) {
            $this->selectedAlbum->addMedia($file)->toMediaCollection();
        }

        $this->showUploadModal = false;
        $this->files = [];
        $this->selectAlbum($this->selectedAlbum->id); // Refresh media list
        session()->flash('message', 'Files uploaded successfully.');
    }

    public function deleteMedia($mediaId)
    {
        Media::findOrFail($mediaId)->delete();
        $this->selectAlbum($this->selectedAlbum->id); // Refresh media list
        session()->flash('message', 'Media deleted successfully.');
    }
}
