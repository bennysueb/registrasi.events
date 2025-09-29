<div>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Media Library') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session()->has('message'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('message') }}</span>
            </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                {{-- UBAH BAGIAN INI: flex-col di layar kecil, md:flex-row di layar medium ke atas --}}
                <div class="p-6 text-gray-900 flex flex-col md:flex-row md:space-x-4 space-y-4 md:space-y-0">

                    {{-- UBAH BAGIAN INI: w-full di layar kecil, md:w-1/4 di layar medium ke atas --}}
                    <aside class="w-full md:w-1/4 border-b md:border-b-0 md:border-r pb-4 md:pb-0 md:pr-4">
                        <h3 class="text-lg font-bold mb-2">Albums</h3>
                        <button wire:click="$set('showAlbumModal', true)" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4">
                            Create New Album
                        </button>
                        <ul>
                            @forelse($albums as $album)
                            <li wire:click="selectAlbum({{ $album->id }})" class="flex justify-between items-center p-2 rounded cursor-pointer {{ optional($selectedAlbum)->id == $album->id ? 'bg-gray-200' : 'hover:bg-gray-100' }}">
                                <span>{{ $album->name }} ({{ $album->media->count() }})</span>
                                <button wire:click.stop="deleteAlbum({{ $album->id }})" onclick="return confirm('Are you sure? This will delete the album and all its media.')" class="text-red-500 hover:text-red-700 text-xs">DELETE</button>
                            </li>
                            @empty
                            <li class="text-gray-500">No albums yet.</li>
                            @endforelse
                        </ul>
                    </aside>

                    {{-- UBAH BAGIAN INI: w-full di layar kecil, md:w-3/4 di layar medium ke atas --}}
                    <main class="w-full md:w-3/4">
                        @if($selectedAlbum)
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="text-lg font-bold">Album: {{ $selectedAlbum->name }}</h3>
                            <button wire:click="$set('showUploadModal', true)" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                Upload to this Album
                            </button>
                        </div>
                        <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-3 lg:grid-cols-5 gap-4">
                            @forelse($selectedAlbum->getMedia() as $media)
                            <div class="relative group">
                                <img src="{{ $media->getUrl('thumbnail') }}" alt="{{ $media->name }}" class="w-full h-32 object-cover rounded-lg">
                                <button wire:click="deleteMedia({{ $media->id }})" class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                                    &times;
                                </button>
                            </div>
                            @empty
                            <p class="text-gray-500 col-span-full text-center mt-16">This album is empty.</p>
                            @endforelse
                        </div>
                        @else
                        <div class="border-2 border-dashed border-gray-300 rounded-lg h-96 p-4 text-center flex items-center justify-center">
                            <p class="text-gray-500">Select an album to view media or upload new files.</p>
                        </div>
                        @endif
                    </main>
                </div>
            </div>
        </div>
    </div>


    @if($showAlbumModal)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
                <form wire:submit.prevent="createAlbum">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Create New Album</h3>
                        <div class="mt-4">
                            <label for="newAlbumName" class="block text-sm font-medium text-gray-700">Album Name</label>
                            <input type="text" wire:model.defer="newAlbumName" id="newAlbumName" class="mt-1 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                            @error('newAlbumName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Save</button>
                        <button type="button" wire:click="$set('showAlbumModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if($showUploadModal)
    <div class="fixed z-10 inset-0 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen">
            <div class="fixed inset-0 bg-gray-500 opacity-75"></div>
            <div class="bg-white rounded-lg overflow-hidden shadow-xl transform transition-all sm:max-w-lg sm:w-full">
                <form wire:submit.prevent="uploadFiles">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Upload Files to "{{ $selectedAlbum->name }}"</h3>
                        <div class="mt-4">
                            <input type="file" wire:model="files" multiple>
                            @error('files.*') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 font-medium text-white hover:bg-blue-700 sm:ml-3 sm:w-auto sm:text-sm">Upload</button>
                        <button type="button" wire:click="$set('showUploadModal', false)" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>