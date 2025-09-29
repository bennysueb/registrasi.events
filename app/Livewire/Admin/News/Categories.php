<?php

namespace App\Livewire\Admin\News;

use App\Models\Category;
use Livewire\Component;
use Illuminate\Support\Str;

class Categories extends Component
{
    public $category_id;
    public $name_en, $name_id;
    public $slug;
    public $parent_id = null;

    public $showModal = false;
    public $isEditMode = false;

    protected $rules = [
        'name_en' => 'required|string|max:255',
    ];

    public function render()
    {
        $categories = Category::whereNull('parent_id')->with('children')->latest()->get();
        $mainCategories = Category::whereNull('parent_id')->get();

        return view('livewire.admin.news.categories', [
            'categories' => $categories,
            'mainCategories' => $mainCategories
        ])->layout('layouts.app');
    }

    public function create()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        $this->category_id = $category->id;
        $this->name_en = $category->getTranslation('name', 'en');
        $this->name_id = $category->getTranslation('name', 'id');
        $this->slug = $category->slug;
        $this->parent_id = $category->parent_id;
        $this->isEditMode = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();
        $data = [
            'name' => ['en' => $this->name_en, 'id' => $this->name_id],
            'slug' => Str::slug($this->name_en),
            'parent_id' => $this->parent_id ?: null,
        ];

        if ($this->isEditMode) {
            Category::find($this->category_id)->update($data);
            session()->flash('message', 'Category updated successfully.');
        } else {
            Category::create($data);
            session()->flash('message', 'Category created successfully.');
        }
        $this->closeModal();
    }

    public function delete($id)
    {
        Category::findOrFail($id)->delete();
        session()->flash('message', 'Category deleted successfully.');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->category_id = null;
        $this->name_en = '';
        $this->name_id = '';
        $this->slug = '';
        $this->parent_id = null;
    }
}
