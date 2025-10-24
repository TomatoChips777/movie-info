<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Movies Dashboard') }}
            </h2>
            <a href="{{ route('movies.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded flex items-center space-x-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add Movie</span>
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Dashboard Stats -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <!-- Total Movies -->
                <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-medium text-gray-500 flex items-center space-x-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                        </svg>
                        <span>Total Movies</span>
                    </h3>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $moviesCount }}</p>
                    <p class="text-sm text-gray-400 mt-1">All movies in your collection.</p>
                </div>

                <!-- Average Rating -->
                <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-medium text-gray-500 flex items-center space-x-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.285 3.955a1 1 0 00.95.69h4.165c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.285 3.955c.3.921-.755 1.688-1.538 1.118l-3.37-2.448a1 1 0 00-1.176 0l-3.37 2.448c-.783.57-1.838-.197-1.538-1.118l1.285-3.955a1 1 0 00-.364-1.118L2.04 9.382c-.783-.57-.38-1.81.588-1.81h4.165a1 1 0 00.95-.69l1.285-3.955z"/>
                        </svg>
                        <span>Average Rating</span>
                    </h3>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $averageRating ? number_format($averageRating, 1) : 'N/A' }}</p>
                    <p class="text-sm text-gray-400 mt-1">Average rating of all movies (0-10).</p>
                </div>

                <!-- Total Genres -->
                <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-medium text-gray-500 flex items-center space-x-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <span>Genres</span>
                    </h3>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $genresCount }}</p>
                    <p class="text-sm text-gray-400 mt-1">Distinct genres in your collection.</p>
                </div>

                <!-- Recently Added -->
                <div class="bg-white shadow rounded-lg p-6 hover:shadow-lg transition">
                    <h3 class="text-lg font-medium text-gray-500 flex items-center space-x-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 1.567-3 3.5S10.343 15 12 15s3-1.567 3-3.5S13.657 8 12 8z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m7.071-11.071l-1.414 1.414M6.343 17.657l-1.414 1.414M21 12h-2M5 12H3m14.071 4.071l-1.414-1.414M6.343 6.343l-1.414-1.414"/>
                        </svg>
                        <span>Recently Added</span>
                    </h3>
                    <p class="mt-2 text-3xl font-bold text-gray-800">{{ $recentMoviesCount }}</p>
                    <p class="text-sm text-gray-400 mt-1">Movies added most recently.</p>
                </div>
            </div>

            <!-- Recent Movies List -->
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Recent Movies</h3>
                    @if($recentMovies->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($recentMovies as $movie)
                                <div class="bg-gray-50 rounded-lg overflow-hidden shadow hover:shadow-md transition">
                                    @if (@isset($movie->poster_image))
                                        <img src="{{ $movie->poster_image }}" alt="{{ $movie->title }} Poster" class="w-full h-auto rounded">
                                    @else
                                        <img src="/assets/posters/no_poster.png" alt="{{ $movie->title }} Poster" class="w-full h-auto rounded">
                                    @endif
                                    <div class="p-4">
                                        <h4 class="font-bold text-gray-800">{{ $movie->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $movie->genre }} | {{ $movie->director }}</p>
                                        <p class="text-sm text-gray-600">Rating: {{ $movie->rating ?? 'N/A' }}</p>
                                        <p class="text-sm text-gray-500">Released: {{ \Carbon\Carbon::parse($movie->release_date)->format('M d, Y') }}</p>
                                        <a href="{{ route('movies.show', $movie) }}" class="mt-2 inline-block text-blue-600 hover:text-blue-900 text-sm font-medium">View Details</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12 text-gray-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L15 12l-5.25-5M12 19V5"/>
                            </svg>
                            <p class="text-lg">No movies have been added yet.</p>
                            <p class="mt-2">Click "Add Movie" to start your collection.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
