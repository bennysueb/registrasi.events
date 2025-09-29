<div>
    <form wire:submit.prevent="save" id="page-builder-form">
        <x-slot name="header">
            <div class="flex justify-between items-center">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Page Builder: <span class="font-normal">{{ $this->page->title }}</span>
                </h2>
                <div>
                    <a href="{{ route('admin.pages.index') }}" class="text-sm text-gray-700 underline mr-4">Back to List</a>
                    {{-- Tombol Save sekarang akan men-trigger form di bawah --}}
                    <button type="submit" form="page-builder-form" class="inline-flex items-center ...">
                        Save Page
                    </button>
                </div>
            </div>
        </x-slot>

        <div class="py-12">
            <div class="max-w-full mx-auto sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row lg:space-x-8">
                    <aside class="w-full lg:w-1/4 mb-8 lg:mb-0">
                        <div class="bg-white p-6 rounded-lg shadow-sm sticky top-8">
                            <h3 class="font-bold text-lg mb-4">Available Sections</h3>
                            <div class="space-y-4">
                                @foreach($availableTemplates as $template)
                                <div wire:click="addBlock('{{ $template->slug }}')" class="p-4 border rounded-md hover:bg-gray-100 hover:shadow-md cursor-pointer transition">
                                    <h4 class="font-semibold">{{ $template->name }}</h4>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </aside>
                    <main class="w-full lg:w-3/4">
                        <div class="bg-white p-6 rounded-lg shadow-sm mb-8">
                            <h3 class="font-bold text-lg mb-4">Page Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="page_title_en" class="block text-sm font-medium text-gray-700">Title (EN)</label>
                                    <input type="text" wire:model.live="title.en" id="page_title_en" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('title.en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="page_title_id" class="block text-sm font-medium text-gray-700">Title (ID)</label>
                                    <input type="text" wire:model.live="title.id" id="page_title_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    @error('title.id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div class="col-span-1 md:col-span-2">
                                    <label for="page_slug" ...>Slug</label>
                                    <input type="text" wire:model.live="slug" ...>
                                    @error('slug') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror

                                    {{-- TAMBAHKAN INI UNTUK MELIHAT SEMUA ERROR --}}
                                    @if ($errors->any())
                                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-2">
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                </div>

                                <div class="col-span-1 md:col-span-2">
                                    <label for="page_status" class="block text-sm font-medium text-gray-700">Status</label>
                                    <select wire:model="status" id="page_status" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-sm min-h-screen">
                            <h3 class="font-bold text-lg mb-4">Page Content</h3>
                            <div class="space-y-6">
                                @forelse($pageBlocks as $index => $block)
                                <div wire:key="{{ $block['id'] }}" class="p-4 border-2 border-dashed rounded-md bg-gray-50">
                                    <div class="flex justify-between items-center">
                                        <h4 class="font-semibold text-gray-800">Section: {{ $block['template_slug'] }}</h4>
                                        <div>
                                            <button type="button" wire:click="editBlock('{{ $block['id'] }}')" class="text-sm text-blue-600 hover:text-blue-800 font-semibold">Edit Content</button>
                                            <button type="button" wire:click="removeBlock('{{ $block['id'] }}')" class="text-sm text-red-600 hover:text-red-800 ml-4">Remove</button>
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center py-12 border-2 border-dashed rounded-md">
                                    <p class="text-gray-500">This page is empty.</p>
                                    <p class="text-gray-500 mt-2">Add a section from the library on the left to get started.</p>
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </main>
                </div>
            </div>
        </div>

        @if($showEditModal && $editingBlockTemplate)
        <div class="fixed z-10 inset-0 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 opacity-75 transition-opacity"></div>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Editing: {{ $editingBlockTemplate->name }}</h3>
                        <div class="mt-6 space-y-4">
                            @foreach($editingBlockTemplate->fields as $field)
                            <div>
                                <label for="field-{{ $field['name'] }}" class="block text-sm font-medium text-gray-700">{{ $field['label'] }}</label>
                                @if($field['type'] === 'textarea')
                                <textarea wire:model="formData.{{ $field['name'] }}" id="field-{{ $field['name'] }}" rows="5" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                                @else
                                <input type="text" wire:model="formData.{{ $field['name'] }}" id="field-{{ $field['name'] }}" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="button" wire:click="updateBlock()" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 sm:ml-3 sm:w-auto sm:text-sm">Save Changes</button>
                        <button type="button" wire:click="closeEditModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </form>
</div>