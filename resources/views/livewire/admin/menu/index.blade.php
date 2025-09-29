<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Menu Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8 text-gray-900">
                    @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                    @endif

                    <div class="flex justify-end mb-4">
                        <button wire:click="create()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                            Create New Menu Item
                        </button>
                    </div>

                    <div class="border rounded-lg p-4">
                        @if($menuItems->isEmpty())
                        <p class="text-gray-500 text-center">No menu items created yet.</p>
                        @else
                        <ul class="space-y-2">
                            @foreach($menuItems as $item)
                            <li class="p-3 bg-gray-50 rounded-md shadow-sm flex justify-between items-center">
                                <div>
                                    <span class="font-semibold">{{ $item->label }}</span>
                                    <span class="text-sm text-gray-500 ml-2">({{ $item->link }})</span>
                                </div>
                                <div>
                                    <button wire:click="edit({{ $item->id }})" class="text-sm text-indigo-600 hover:text-indigo-800">Edit</button>
                                    <button wire:click="delete({{ $item->id }})" wire:confirm="Are you sure?" class="text-sm text-red-600 hover:text-red-800 ml-4">Delete</button>
                                </div>
                            </li>
                            @if($item->children->isNotEmpty())
                            <ul class="ml-8 space-y-2">
                                @foreach($item->children as $child)
                                <li class="p-3 bg-white rounded-md border flex justify-between items-center">
                                    <div>
                                        <span class="font-semibold">{{ $child->label }}</span>
                                        <span class="text-sm text-gray-500 ml-2">({{ $child->link }})</span>
                                    </div>
                                    <div>
                                        <button wire:click="edit({{ $child->id }})" class="text-sm text-indigo-600 hover:text-indigo-800">Edit</button>
                                        <button wire:click="delete({{ $child->id }})" wire:confirm="Are you sure?" class="text-sm text-red-600 hover:text-red-800 ml-4">Delete</button>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                            @endif
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($showModal)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 opacity-75 transition-opacity"></div>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <form wire:submit="save">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            {{ $isEditMode ? 'Edit Menu Item' : 'Create New Menu Item' }}
                        </h3>
                        <div class="mt-6 space-y-4">
                            <div>
                                <label for="label_en" class="block text-sm font-medium text-gray-700">Label (EN)</label>
                                <input type="text" wire:model="label_en" id="label_en" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('label_en') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="label_id" class="block text-sm font-medium text-gray-700">Label (ID)</label>
                                <input type="text" wire:model="label_id" id="label_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('label_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="link" class="block text-sm font-medium text-gray-700">Link (URL)</label>
                                <input type="text" wire:model="link" id="link" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                @error('link') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="parent_id" class="block text-sm font-medium text-gray-700">Parent Menu (Optional)</label>
                                <select wire:model="parent_id" id="parent_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    <option value="">-- No Parent --</option>
                                    @foreach($parentOptions as $id => $label)
                                    <option value="{{ $id }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="target" class="block text-sm font-medium text-gray-700">Target</label>
                                <select wire:model="target" id="target" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    <option value="_self">Open in same tab</option>
                                    <option value="_blank">Open in new tab</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 sm:ml-3 sm:w-auto sm:text-sm">Save</button>
                        <button type="button" wire:click="closeModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>