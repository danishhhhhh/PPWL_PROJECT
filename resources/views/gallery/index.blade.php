@extends('layouts.windmill')

@section('content')
    <div class="w-full">
        <!-- Header -->
        <div class="flex items-center justify-between my-6">
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                Gallery
            </h2>
            <a
                href="{{ route('gallery.create') }}"
                class="flex items-center justify-between px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple shadow-sm"
            >
                <span>Tambah Foto</span>
                <span class="ml-2" aria-hidden="true">+</span>
            </a>
        </div>

        <!-- Flash Message -->
        @if(session('success'))
            <div class="p-4 mb-6 text-sm font-semibold text-green-700 bg-green-100 rounded-lg dark:bg-green-700 dark:text-green-100 shadow-xs">
                {{ session('success') }}
            </div>
        @endif

        <!-- Grid Gallery -->
        @if(count($galleries) > 0)
            <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 flex flex-col justify-between hover:shadow-md transition-shadow duration-150">
                        <div>
                            <a
                                class="block card-img-container mb-4 bg-gray-100 dark:bg-gray-700"
                                href="{{ asset('storage/posts_image/' . $gallery->picture) }}"
                                data-lightbox="roadtrip"
                                data-title="{{ $gallery->title }} - {{ $gallery->description }}"
                            >
                                <img
                                    class="object-cover w-full h-full rounded-lg"
                                    style="width: 100%; height: 100%; object-fit: cover;"
                                    src="{{ asset('storage/posts_image/' . $gallery->picture) }}"
                                    alt="{{ $gallery->title }}"
                                    loading="lazy"
                                />
                            </a>

                            <div class="mb-4">
                                <h4 class="text-lg font-semibold text-gray-700 dark:text-gray-200 truncate" title="{{ $gallery->title }}">
                                    {{ $gallery->title }}
                                </h4>
                                <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                    {{ $gallery->description }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3 pt-3 border-t border-gray-100 dark:border-gray-700">
                            <a
                                href="{{ route('gallery.edit', $gallery->id) }}"
                                class="flex items-center justify-center flex-1 px-3 py-2 text-xs font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple shadow-xs"
                            >
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"></path>
                                </svg>
                                Edit
                            </a>
                            <form
                                action="{{ route('gallery.destroy', $gallery->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus gambar ini?')"
                                class="flex-1"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="w-full flex items-center justify-center px-3 py-2 text-xs font-medium leading-5 text-red-600 transition-colors duration-150 border border-red-300 dark:border-red-600 rounded-lg hover:bg-red-50 hover:border-red-400 dark:hover:bg-red-600 dark:hover:text-white dark:text-red-400 focus:outline-none focus:shadow-outline-red"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                                    </svg>
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">Tidak ada data.</p>
            </div>
        @endif

        <div class="mt-4">
            {{ $galleries->links() }}
        </div>
    </div>
@endsection
