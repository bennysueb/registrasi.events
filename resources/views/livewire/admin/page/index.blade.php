<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manage Pages') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-end mb-4">
                        {{-- Tombol ini sekarang memanggil method create() yang baru --}}
                        <button wire:click="create()" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                            Create New Page
                        </button>
                    </div>

                    @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <span class="block sm:inline">{{ session('message') }}</span>
                    </div>
                    @endif

                    <div class="mb-4">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            placeholder="Search by page title..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>

                    <table class="min-w-full divide-y divide-gray-200 responsive-table">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title (EN)</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($pages as $page)
                            <tr>
                                <td data-label="Title (EN)" class="px-6 py-4 whitespace-nowrap">{{ $page->getTranslation('title', 'en') }}</td>
                                <td data-label="Slug" class="px-6 py-4 whitespace-nowrap">{{ $page->slug }}</td>
                                <td data-label="Status" class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $page->status == 'published' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                        {{ $page->status }}
                                    </span>
                                </td>
                                <td data-label="Actions" class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    {{-- Link Edit sudah benar, mengarah ke builder --}}
                                    <a href="{{ route('admin.pages.builder', $page->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <button wire:click="delete({{ $page->id }})" onclick="return confirm('Are you sure you want to delete this page?')" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-4">
                        {{ $pages->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>