<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Movie</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6">
                <form action="{{ route('movies.update', $movie) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <x-input-label for="title" value="Title" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                        value="{{ old('title', $movie->title) }}" required />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />

                    <x-input-label for="slug" value="Slug" class="mt-4" />
                    <x-text-input id="slug" name="slug" type="text"
                        class="mt-1 block w-full bg-gray-100 cursor-not-allowed" value="{{ old('slug', $movie->slug) }}"
                        readonly />
                    <x-input-error :messages="$errors->get('slug')" class="mt-2" />


                    <x-input-label for="synopsis" value="Synopsis" class="mt-4" />
                    <textarea id="synopsis" name="synopsis" class="mt-1 block w-full border rounded-md" rows="4">{{ old('synopsis', $movie->synopsis) }}</textarea>
                    <x-input-error :messages="$errors->get('synopsis')" class="mt-2" />

                    <x-input-label for="genre" value="Genre" class="mt-4" />
                    <x-text-input id="genre" name="genre" type="text" class="mt-1 block w-full"
                        value="{{ old('genre', $movie->genre) }}" required />
                    <x-input-error :messages="$errors->get('genre')" class="mt-2" />

                    <x-input-label for="director" value="Director" class="mt-4" />
                    <x-text-input id="director" name="director" type="text" class="mt-1 block w-full"
                        value="{{ old('director', $movie->director) }}" required />
                    <x-input-error :messages="$errors->get('director')" class="mt-2" />

                    <x-input-label for="release_date" value="Release Date" class="mt-4" />
                    <x-text-input id="release_date" name="release_date" type="date" class="mt-1 block w-full"
                        value="{{ old('release_date', \Carbon\Carbon::parse($movie->release_date)->format('Y-m-d')) }}"
                        required />
                    <x-input-error :messages="$errors->get('release_date')" class="mt-2" />

                    <x-input-label for="rating" value="Rating" class="mt-4" />
                    <x-text-input id="rating" name="rating" type="number" step="0.1" min="0"
                        max="10" class="mt-1 block w-full" value="{{ old('rating', $movie->rating) }}" />
                    <x-input-error :messages="$errors->get('rating')" class="mt-2" />

                    <x-input-label for="duration_minutes" value="Duration (minutes)" class="mt-4" />
                    <x-text-input id="duration_minutes" name="duration_minutes" type="number" class="mt-1 block w-full"
                        value="{{ old('duration_minutes', $movie->duration_minutes) }}" />
                    <x-input-error :messages="$errors->get('duration_minutes')" class="mt-2" />

                     <x-input-label for="poster_image" value="Poster-Image" class="mt-4" />
                    <x-text-input id="poster_image" name="poster_image" type="text" class="mt-1 block w-full"
                        value="{{ old('poster_image', $movie->poster_image) }}" required />
                    <x-input-error :messages="$errors->get('poster_image')" class="mt-2" />

                    <div class="mt-6">
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
                        <a href="{{ route('movies.index') }}"
                            class="ml-2 px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
