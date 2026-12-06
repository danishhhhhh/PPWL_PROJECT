@extends('layouts.windmill')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="flex items-center justify-between my-6">
        <div>
            <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ $rent->name }}
            </h2>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Galeri foto untuk barang rental ini
            </p>
        </div>
        <a
            href="{{ route('rents.list') }}"
            class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray"
        >
            Kembali ke List Rental
        </a>
    </div>

    <!-- Grid Galeri Foto -->
    <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">
        @forelse($galleries as $data)
            <div class="min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 hover:shadow-md transition-shadow duration-150">
                <a
                    href="{{ asset('storage/posts_image/' . $data->picture) }}"
                    data-lightbox="rent-gallery"
                    data-title="{{ $data->description }}"
                    class="block card-img-container mb-2 bg-gray-100 dark:bg-gray-700"
                >
                    <img
                        src="{{ asset('storage/posts_image/' . $data->picture) }}"
                        alt="{{ $data->title }}"
                        class="object-cover w-full h-full rounded-lg"
                        style="width: 100%; height: 100%; object-fit: cover;"
                        loading="lazy"
                    />
                </a>
                <h5 class="text-sm font-semibold text-gray-700 dark:text-gray-200 truncate" title="{{ $data->title }}">
                    {{ $data->title }}
                </h5>
                <p class="mt-1 text-xs text-gray-600 dark:text-gray-400">
                    {{ $data->description }}
                </p>
            </div>
        @empty
            <div class="col-span-full p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 text-center">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    Belum ada foto galeri untuk barang rental ini.
                </p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $galleries->links() }}
    </div>
</div>
@endsection
