@extends('layouts.windmill')

@section('content')
<div class="w-full">
    <!-- Header -->
    <div class="flex items-center justify-between my-6">
        <h2 class="text-2xl font-semibold text-gray-700 dark:text-gray-200">
            Edit Foto Gallery
        </h2>
        <a
            href="{{ route('gallery.index') }}"
            class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray"
        >
            Kembali
        </a>
    </div>

    <!-- Error Alert Box -->
    @if(count($errors) > 0)
        <div class="p-4 mb-8 text-sm font-semibold text-red-700 bg-red-100 rounded-lg dark:bg-red-700 dark:text-red-100 shadow-xs">
            <span class="block font-bold mb-1">Perhatian:</span>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Card -->
    <div class="px-4 py-3 mb-8 bg-white rounded-lg shadow-md dark:bg-gray-800">
        <form method="POST" action="{{ route('gallery.update', $gallery->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Title -->
            <label class="block text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-medium">Judul</span>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ old('title', $gallery->title) }}"
                    placeholder="Masukkan judul foto..."
                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input @error('title') border-red-600 focus:border-red-600 @enderror"
                    required
                />
                @error('title')
                    <span class="text-xs text-red-600 dark:text-red-400 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Description -->
            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-medium">Deskripsi</span>
                <textarea
                    name="description"
                    id="description"
                    rows="5"
                    placeholder="Masukkan deskripsi foto..."
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-textarea focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray @error('description') border-red-600 focus:border-red-600 @enderror"
                    required
                >{{ old('description', $gallery->description) }}</textarea>
                @error('description')
                    <span class="text-xs text-red-600 dark:text-red-400 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Barang Rental -->
            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-medium">Barang Rental (Opsional)</span>
                <select
                    name="rent_id"
                    id="rent_id"
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray @error('rent_id') border-red-600 focus:border-red-600 @enderror"
                >
                    <option value="">-- Pilih Barang Rental --</option>
                    @foreach($rents as $rent)
                        <option value="{{ $rent->id }}" {{ old('rent_id', $gallery->rent_id) == $rent->id ? 'selected' : '' }}>
                            {{ $rent->name }}
                        </option>
                    @endforeach
                </select>
                @error('rent_id')
                    <span class="text-xs text-red-600 dark:text-red-400 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Current Picture Preview -->
            @if($gallery->picture && $gallery->picture !== 'noimage.png')
                <div class="mt-4">
                    <span class="block text-sm font-medium text-gray-700 dark:text-gray-400 mb-2">Gambar Saat Ini</span>
                    <div class="w-64 card-img-container bg-gray-100 dark:bg-gray-700">
                        <img
                            src="{{ asset('storage/posts_image/' . $gallery->picture) }}"
                            alt="{{ $gallery->title }}"
                            class="object-cover w-full h-full rounded-lg"
                            style="width: 100%; height: 100%; object-fit: cover;"
                        />
                    </div>
                </div>
            @endif

            <!-- New Picture -->
            <label class="block mt-4 text-sm">
                <span class="text-gray-700 dark:text-gray-400 font-medium">Ganti Gambar (Opsional)</span>
                <input
                    type="file"
                    name="picture"
                    id="input-file"
                    accept="image/*"
                    class="block w-full mt-1 text-sm dark:text-gray-300 dark:border-gray-600 dark:bg-gray-700 form-input @error('picture') border-red-600 @enderror"
                />
                <span class="text-xs text-gray-500 dark:text-gray-400 mt-1 block">Kosongkan jika tidak ingin mengganti gambar. Format: gambar, maksimal 1999 KB.</span>
                @error('picture')
                    <span class="text-xs text-red-600 dark:text-red-400 font-semibold mt-1 block">{{ $message }}</span>
                @enderror
            </label>

            <!-- Action Buttons -->
            <div class="flex items-center space-x-4 mt-6">
                <button
                    type="submit"
                    class="px-4 py-2 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple"
                >
                    Simpan Perubahan
                </button>
                <a
                    href="{{ route('gallery.index') }}"
                    class="px-4 py-2 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray"
                >
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
