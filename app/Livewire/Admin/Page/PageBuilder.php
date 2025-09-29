<?php

namespace App\Livewire\Admin\Page;

use App\Models\Page;
use App\Models\SectionTemplate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class PageBuilder extends Component
{
    public $pageId;

    public function getPageProperty()
    {
        return Page::find($this->pageId);
    }

    public $availableTemplates;
    public array $pageBlocks = [];
    public array $title = ['en' => '', 'id' => ''];
    public string $slug = '';

    public bool $showEditModal = false;
    public ?string $editingBlockId = null;

    public string $status = 'draft';

    // DIUBAH: Nama properti disesuaikan agar cocok dengan dynamic-form-renderer
    public array $formData = [];

    public ?SectionTemplate $editingBlockTemplate = null;

    public function mount(Page $page)
    {
        $this->pageId = $page->id;
        $this->availableTemplates = SectionTemplate::query()->orderBy('name')->get();
        $this->pageBlocks = is_array($page->content) ? $page->content : [];
        $this->title = $page->getTranslations('title');
        $this->slug = $page->slug;
        $this->status = $page->status;
    }

    public function updatedTitleEn($value)
    {
        $this->slug = Str::slug($value);
    }

    public function save()
    {

        $validatedData = $this->validate([
            'title.en' => 'required|string|max:255',
            'title.id' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('pages', 'slug')->ignore($this->pageId),
            ],
            'status' => 'required|in:draft,published',
        ]);

        $pageToSave = $this->page;
        $pageToSave->setTranslation('title', 'en', $validatedData['title']['en']);
        $pageToSave->setTranslation('title', 'id', $validatedData['title']['id']);
        $pageToSave->slug = $validatedData['slug'];
        $pageToSave->status = $this->status;
        $pageToSave->content = $this->pageBlocks;
        $pageToSave->save();

        session()->flash('message', 'Page has been saved successfully!');
        return redirect()->route('admin.pages.index');
    }

    public function addBlock($templateSlug)
    {
        $template = SectionTemplate::where('slug', $templateSlug)->firstOrFail();
        $data = [];
        foreach ($template->fields as $field) {
            $data[$field['name']] = '';
        }
        $this->pageBlocks[] = ['id' => uniqid('block_'), 'template_slug' => $template->slug, 'data' => $data];
    }

    public function removeBlock($blockId)
    {
        $this->pageBlocks = array_values(array_filter($this->pageBlocks, fn($block) => $block['id'] !== $blockId));
    }

    public function editBlock($blockId)
    {
        $blockIndex = array_search($blockId, array_column($this->pageBlocks, 'id'));
        if ($blockIndex === false) return;
        $block = $this->pageBlocks[$blockIndex];
        $this->editingBlockId = $block['id'];

        // DIUBAH: Menggunakan properti formData
        $this->formData = $block['data'];

        $this->editingBlockTemplate = SectionTemplate::where('slug', $block['template_slug'])->first();
        $this->showEditModal = true;
    }

    public function updateBlock()
    {
        $blockIndex = array_search($this->editingBlockId, array_column($this->pageBlocks, 'id'));
        if ($blockIndex !== false) {
            // DIUBAH: Menyimpan dari properti formData
            $this->pageBlocks[$blockIndex]['data'] = $this->formData;
        }
        $this->closeEditModal();
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingBlockId = null;

        // DIUBAH: Mereset properti formData
        $this->formData = [];

        $this->editingBlockTemplate = null;
    }

    public function render()
    {
        return view('livewire.admin.page.page-builder')
            ->layout('layouts.app');
    }
}
