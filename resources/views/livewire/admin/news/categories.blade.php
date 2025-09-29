<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('News Categories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-end mb-4">
                        <button wire:click="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create New Category
                        </button>
                    </div>
                    @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        {{ session('message') }}
                    </div>
                    @endif

                    <div class="space-y-4">
                        @forelse($categories as $category)
                        <div class="p-4 border rounded-md">
                            <div class="flex justify-between items-center">
                                <span class="font-bold">{{ $category->name }}</span>
                                <div>
                                    <button wire:click="edit({{ $category->id }})" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                                    <button wire:click="delete({{ $category->id }})" onclick="return confirm('Are you sure? Deleting this will also delete its sub-categories.')" class="text-red-600 hover:text-red-900 ml-4 text-sm">Delete</button>
                                </div>
                            </div>
                            @if($category->children->isNotEmpty())
                            <div class="mt-2 pl-6 border-l-2">
                                @foreach($category->children as $subCategory)
                                <div class="flex justify-between items-center py-1">
                                    <span>- {{ $subCategory->name }}</span>
                                    <div>
                                        <button wire:click="edit({{ $subCategory->id }})" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                                        <button wire:click="delete({{ $subCategory->id }})" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 ml-4 text-sm">Delete</button>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                        @empty
                        <p class="text-gray-500">No categories created yet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($showModal)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
                <form wire:submit.prevent="save">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">{{ $isEditMode ? 'Edit Category' : 'Create Category' }}</h3>
                        <div class="mt-4">
                            <label for="name_en" class="block text-sm font-medium text-gray-700">Name (EN)</label>
                            <input type="text" wire:model.defer="name_en" id="name_en" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('name_en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="mt-4">
                            <label for="name_id" class="block text-sm font-medium text-gray-700">Name (ID)</label>
                            <input type="text" wire:model.defer="name_id" id="name_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                        </div>
                        <div class="mt-4">
                            <label for="parent_id" class="block text-sm font-medium text-gray-700">Parent Category</label>
                            <select wire:model.defer="parent_id" id="parent_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                                <option value="">None (this is a main category)</option>
                                @foreach($mainCategories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm">Save</button>
                        <button type="button" wire:click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:mt-0 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>