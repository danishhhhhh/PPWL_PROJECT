@extends('layouts.windmill')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="flex items-center justify-between my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            List Rental
        </h2>
        <a
            href="{{ route('rents.index') }}"
            class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray"
        >
            Kelola Rental
        </a>
    </div>

    <!-- Grid List Rental -->
    @if(count($rents) > 0)
        <div class="grid gap-6 mb-8 md:grid-cols-2 xl:grid-cols-3">
            @foreach($rents as $rent)
                <a
                    href="{{ route('galeri.rent', $rent->rent_seo) }}"
                    class="block min-w-0 p-4 bg-white rounded-lg shadow-xs dark:bg-gray-800 hover:shadow-md transition-shadow duration-150"
                >
                    <div class="card-img-container mb-4 bg-gray-100 dark:bg-gray-700">
                        @if($rent->image)
                            <img
                                class="object-cover w-full h-full rounded-lg"
                                style="width: 100%; height: 100%; object-fit: cover;"
                                src="{{ asset('storage/' . $rent->image) }}"
                                alt="{{ $rent->name }}"
                                loading="lazy"
                            />
                        @else
                            <div class="flex flex-col items-center justify-center w-full h-full text-gray-400 dark:text-gray-500 bg-gray-100 dark:bg-gray-700" style="width: 100%; height: 100%;">
                                <svg width="40" height="40" style="width: 40px; height: 40px;" class="mb-2 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span class="text-xs font-medium">Foto Belum Tersedia</span>
                            </div>
                        @endif
                    </div>

                    <h4 class="text-lg font-semibold text-gray-700 dark:text-gray-200 truncate hover:text-purple-600 dark:hover:text-purple-400" title="{{ $rent->name }}">
                        {{ $rent->name }}
                    </h4>
                    <p class="mt-1 text-xs text-purple-600 dark:text-purple-400 font-medium">
                        Lihat Galeri Foto &rarr;
                    </p>
                </a>
            @endforeach
        </div>
    @else
        <div class="p-6 bg-white rounded-lg shadow-xs dark:bg-gray-800 text-center">
            <p class="text-sm text-gray-600 dark:text-gray-400">Belum ada data rental.</p>
        </div>
    @endif

    <div class="mt-4">
        {{ $rents->links() }}
    </div>
</div>
@endsection
