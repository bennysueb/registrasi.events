<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('GreenNews Management') }}
        </h2>
    </x-slot>


    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold">All Posts</h3>
                        <button wire:click="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Create New Post
                        </button>
                    </div>

                    @if (session()->has('message'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        {{ session('message') }}
                    </div>
                    @endif

                    <div class="mb-4">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by title..." class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm">
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Author</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Published At</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($posts as $post)
                                <tr wire:key="{{ $post->id }}">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <img src="{{ $post->getFirstMediaUrl('featured', 'thumbnail') ?: 'https://via.placeholder.com/150' }}" alt="Thumbnail" class="w-16 h-12 object-cover rounded">
                                    </td>
                                    <td class="px-6 py-4 whitespace-normal">
                                        <div class="text-sm font-medium text-gray-900">{{ $post->getTranslation('title', 'en') }}</div>
                                        <div class="text-xs text-gray-500">{{ Str::limit($post->getTranslation('title', 'id'), 40) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            {{ $post->category->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                        {{ $post->author->name ?? 'N/A' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $post->published_at ? $post->published_at->format('d M Y, H:i') : 'Draft' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button wire:click="edit({{ $post->id }})" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                        <button wire:click="delete({{ $post->id }})" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-900 ml-4">Delete</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                        No posts found. Try creating one!
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4">
                        {{ $posts->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- Modal Form dengan Layout Sesuai Referensi --}}
    @if($showModal)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-6xl sm:w-full">
                <form wire:submit.prevent="save">
                    <div class="p-6 flex flex-col md:flex-row md:space-x-6">
                        {{-- Kolom Kiri (Konten Utama) --}}
                        <div class="w-full md:w-2/3 space-y-6">

                            {{-- Judul (EN & ID) --}}
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="title_en" class="block text-sm font-medium text-gray-700">Title (EN)</label>
                                    <input type="text" wire:model.defer="title_en" id="title_en" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>
                                <div>
                                    <label for="title_id" class="block text-sm font-medium text-gray-700">Title (ID)</label>
                                    <input type="text" wire:model.defer="title_id" id="title_id" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                </div>
                            </div>

                            {{-- Konten (EN & ID) --}}
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Content</label>
                                <div class="mt-1 space-y-4">
                                    <div wire:ignore>
                                        <label for="content_en" class="block text-xs font-medium text-gray-500">English</label>
                                        <x-ckeditor wire:model.defer="content_en" id="content_en"></x-ckeditor>
                                    </div>
                                    <div wire:ignore>
                                        <label for="content_id" class="block text-xs font-medium text-gray-500">Indonesia</label>
                                        <x-ckeditor wire:model.defer="content_id" id="content_id"></x-ckeditor>
                                    </div>
                                </div>
                            </div>

                            {{-- Kotak untuk SEO --}}
                            <div class="p-4 border rounded-md">
                                <h4 class="font-semibold">SEO Details</h4>
                                <div class="mt-2 space-y-2">
                                    <div>
                                        <label class="text-sm font-medium text-gray-700">Meta Title</label>
                                        <input type="text" wire:model.defer="seo_title" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-gray-700">Keywords (comma-separated)</label>
                                        <input type="text" wire:model.defer="seo_keywords" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                                    </div>
                                    <div>
                                        <label class="text-sm font-medium text-gray-700">Meta Description</label>
                                        <textarea wire:model.defer="seo_description" rows="3" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan (Sidebar Metadata) --}}
                        <div class="w-full md:w-1/3 space-y-4 mt-6 md:mt-0">
                            {{-- Tipe Post --}}
                            <div>
                                <label for="type" class="block text-sm font-medium text-gray-700">Post Type</label>
                                <select wire:model.live="type" id="type" class="mt-1 block w-full ...">
                                    <option value="article">Article</option>
                                    <option value="video">Video</option>
                                    <option value="audio">Audio</option>
                                </select>
                            </div>

                            {{-- Form Dinamis berdasarkan Tipe --}}
                            @if($type === 'article')
                            <div class="p-4 border rounded-md space-y-2">
                                <h4 class="font-semibold text-sm">Article Source</h4>
                                <div><label class="text-xs">Source Name</label><input type="text" wire:model.defer="source_name" class="w-full text-sm ..."></div>
                                <div><label class="text-xs">Source URL</label><input type="url" wire:model.live.debounce.500ms="source_url" class="w-full text-sm ..."></div>
                            </div>
                            @elseif($type === 'video' || $type === 'audio')
                            <div class="p-4 border rounded-md">
                                <label class="block text-sm font-medium text-gray-700">{{ ucfirst($type) }} URL</label>
                                <input type="url" wire:model.defer="media_url" placeholder="e.g. YouTube, SoundCloud link" class="mt-1 block w-full ...">
                            </div>
                            @endif

                            {{-- Gambar Unggulan --}}
                            <div>
                                <label>Featured Image</label>
                                <input type="file" wire:model="photo_upload" class="mt-1 text-sm ...">
                                {{-- Preview --}}
                                @if ($photo_upload)
                                <img src="{{ $photo_upload->temporaryUrl() }}" class="mt-2 rounded shadow">
                                @elseif ($existing_photo_url)
                                <img src="{{ $existing_photo_url }}" class="mt-2 rounded shadow">
                                @endif
                            </div>

                            {{-- Kategori & Sub-Kategori --}}
                            <div>
                                <label>Category</label>
                                <select wire:model.live="category_id" class="w-full ...">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @if(!empty($subCategories))
                            <div>
                                <label>Sub Category</label>
                                <select wire:model="subcategory_id" class="w-full ...">
                                    <option value="">Select Sub Category</option>
                                    @foreach($subCategories as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif

                            {{-- Opsi Visibilitas --}}
                            <div class="p-4 border rounded-md">
                                <h4 class="font-semibold">Visibility & Flags</h4>
                                <div class="mt-2 space-y-2">
                                    <label class="flex items-center"><input type="checkbox" wire:model="visibility_options" value="featured"> <span class="ml-2 text-sm">Add to Featured</span></label>
                                    <label class="flex items-center"><input type="checkbox" wire:model="visibility_options" value="breaking"> <span class="ml-2 text-sm">Add to Breaking</span></label>
                                    <label class="flex items-center"><input type="checkbox" wire:model="visibility_options" value="recommended"> <span class="ml-2 text-sm">Add to Recommended</span></label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-6 py-3 text-right">
                        <button type="button" wire:click="closeModal()" class="...">Cancel</button>
                        <button type="submit" class="...">Save Post</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>