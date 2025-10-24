<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $movie->title }}</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow sm:rounded-lg p-6 space-y-4">
                 @if (@isset($movie->poster_image))
                    <img src="{{ $movie->poster_image }}" alt="{{ $movie->title }} Poster" class="w-full h-auto rounded">
                @else
                    <img src="/assets/posters/no_poster.png" alt="{{ $movie->title }} Poster" class="w-full h-auto rounded">
                @endif
                {{-- @if($movie->poster_image)
                    <img src="{{ asset('storage/' . $movie->poster_image) }}" alt="Poster" class="w-64 mx-auto">
                @endif --}}

                <p><strong>Title:</strong> {{ $movie->title }}</p>
                <p><strong>Slug:</strong> {{ $movie->slug }}</p>
                <p><strong>Genre:</strong> {{ $movie->genre }}</p>
                <p><strong>Director:</strong> {{ $movie->director }}</p>
                <p><strong>Release Date:</strong> {{ \Carbon\Carbon::parse($movie->release_date)->format('M d, Y') }}</p>
                <p><strong>Rating:</strong> {{ $movie->rating ?? 'N/A' }}</p>
                <p><strong>Duration:</strong> {{ $movie->duration_minutes ?? 'N/A' }} minutes</p>
                <p><strong>Synopsis:</strong></p>
                <p class="whitespace-pre-wrap">{{ $movie->synopsis ?? 'N/A' }}</p>

                <div class="mt-4">
                    <a href="{{ route('movies.edit', $movie) }}" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">Edit</a>
                    <a href="{{ route('movies.index') }}" class="ml-2 px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Back</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
