<?php

namespace App\Livewire\Admin\News;

use App\Models\Category;
use App\Models\Post;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Models\User;


class Index extends Component
{
    use WithFileUploads, WithPagination;

    public $post_id;
    public $title_en, $title_id;
    public $type = 'article';
    public $content_en, $content_id;
    public $media_url;
    public $photo_upload;
    public $existing_photo_url;
    public $category_id, $subcategory_id;
    public $published_at;
    public array $visibility_options = [];
    public $seo_title, $seo_keywords, $seo_description;
    public $source_name, $source_url, $source_favicon_url;
    public $slug;
    public $user_id;

    public $showModal = false;
    public $isEditMode = false;
    public string $search = '';


    public $categories, $subCategories = [];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    // Ambil favicon secara otomatis saat Source URL diisi
    public function updatedSourceUrlAutomatic($value)
    {
        try {
            $domain = parse_url($value, PHP_URL_HOST);
            if ($domain) {
                $this->source_favicon_url = 'https://www.google.com/s2/favicons?domain=' . $domain . '&sz=32';
            }
        } catch (\Exception $e) {
            // Abaikan jika URL tidak valid
        }
    }

    public function mount()
    {
        $this->categories = Category::whereNull('parent_id')->get();
    }

    public function updatedCategoryId($value)
    {
        $this->subCategories = Category::where('parent_id', $value)->get();
        $this->subcategory_id = null;
    }

    public function updatedSourceUrl($value)
    {
        try {
            $domain = parse_url($value, PHP_URL_HOST);
            if ($domain) {
                $this->source_favicon_url = 'https://www.google.com/s2/favicons?domain=' . $domain . '&sz=32';
            }
        } catch (\Exception $e) {
        }
    }

    public function render()
    {
        $posts = Post::with('category')->latest()->paginate(15);
        return view('livewire.admin.news.index', ['posts' => $posts])->layout('layouts.app');
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->post_id = $post->id;
        $this->title_en = $post->getTranslation('title', 'en');
        $this->title_id = $post->getTranslation('title', 'id');
        $this->type = $post->type;
        $this->content_en = $post->getTranslation('content', 'en');
        $this->content_id = $post->getTranslation('content', 'id');
        $this->media_url = $post->media_url;
        $this->source_name = $post->source_name;
        $this->source_url = $post->source_url;
        $this->source_favicon_url = $post->source_favicon_url;
        $this->published_at = $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : null;
        $this->category_id = $post->category_id;
        $this->subcategory_id = $post->subcategory_id;


        if ($this->category_id) {
            $this->subCategories = Category::where('parent_id', $this->category_id)->get();
        }
        $this->subcategory_id = $post->subcategory_id;
        $this->visibility_options = $post->visibility_options ?? [
            'title' => $this->seo_title,
            'keywords' => $this->seo_keywords,
            'description' => $this->seo_description,
        ];

        $this->user_id = auth()->id();
        $this->existing_photo_url = $post->getFirstMediaUrl('featured', 'thumbnail');

        $this->isEditMode = true;
        $this->showModal = true;
        $this->dispatch('set-ckeditor-content', id: 'content_en', content: $this->content_en);
        $this->dispatch('set-ckeditor-content', id: 'content_id', content: $this->content_id);
    }

    public function save()
    {
        $this->validate([
            'title_en' => 'required',
            'type' => 'required',
            'category_id' => 'required'
        ]);
        $slug = Str::slug($this->title_en);

        $data = [
            'title' => ['en' => $this->title_en, 'id' => $this->title_id],
            'slug' => $slug,
            'type' => $this->type,
            'content' => ['en' => $this->content_en, 'id' => $this->content_id],
            'media_url' => $this->media_url,
            'source_name' => $this->source_name,
            'source_url' => $this->source_url,
            'source_favicon_url' => $this->source_favicon_url,
            'published_at' => $this->published_at,
            'category_id' => $this->category_id,
            'subcategory_id' => $this->subcategory_id,
            'user_id' => auth()->id(),
            'visibility_options' => $this->visibility_options,
            'seo_meta' => [
                'title' => $this->seo_title,
                'keywords' => $this->seo_keywords,
                'description' => $this->seo_description,
            ],
        ];

        $post = Post::updateOrCreate(['id' => $this->post_id], $data);

        if ($this->photo_upload) {
            $post->clearMediaCollection('featured');
            $post->addMedia($this->photo_upload->getRealPath())->toMediaCollection('featured');
        }

        $this->closeModal();
        session()->flash('message', 'Post successfully saved.');
    }

    public function delete($id)
    {
        Post::findOrFail($id)->delete();
        session()->flash('message', 'Post successfully deleted.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->post_id = null;
        $this->title_en = '';
        $this->title_id = '';
        $this->slug = '';
        $this->type = 'article';
        $this->content_en = '';
        $this->content_id = '';
        $this->media_url = '';
        $this->photo_upload = null;
        $this->existing_photo_url = null;
        $this->source_name = '';
        $this->source_url = '';
        $this->source_favicon_url = '';
        $this->published_at = now()->format('Y-m-d\TH:i');
    }
}
