<x-app-layout>

    <div class="py-12 overflow-x-hidden relative">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6 relative">

            <!-- Video Background -->
            <video autoplay loop muted playsinline class="fixed top-0 left-0 w-screen h-screen object-cover z-[-10] pointer-events-none">
               <source src="assets/bg/small_globe.mp4" type="video/mp4">

            </video>

            <!-- Header -->
            <div class="relative bg-black/50 p-6 rounded-br-lg mb-10">
                <p class="text-8xl font-bold text-red-500">Laraflix</p>
                <p class="text-lg text-white">Movie Information System (Group 2)</p>

                <div class="mt-4">
                    <input
                        type="text"
                        id="searchInput"
                        placeholder="Search movies..."
                        class="border border-gray-400 rounded px-4 py-2 w-full mb-2 text-gray-800 focus:outline-none focus:ring-2 focus:ring-red-500"
                    >

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        @auth
                          <a href="{{ route('movies.create') }}"
                            class="ml-2 px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">Create</a>
                            {{-- <button
                                class="bg-blue-500 hover:bg-blue-600 text-white rounded px-4 py-2 transition"
                                onclick="openAddMovieModal()"
                            >
                                Add Movie
                            </button> --}}
                        @else
                            <button
                                class="bg-green-500 hover:bg-green-600 text-white rounded px-4 py-2 transition"
                                onclick="window.location.href='{{ route('login') }}'"
                            >
                                Login to Add Movie
                            </button>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Movie Cards -->
            <div class="relative">
                @if ($movies->isEmpty())
                    <p class="text-white text-center">No movies added yet.</p>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($movies as $movie)
                            <div
                                class="bg-gray-900 text-white rounded-lg p-4 shadow-md transform transition-all duration-300 hover:scale-105 hover:bg-gray-800 hover:shadow-lg cursor-pointer flex flex-col justify-between items-center"
                            >
                                <div class="poster mb-2">
                                    @if (@isset($movie->poster_image))
                                        <img src="{{ $movie->poster_image }}" alt="{{ $movie->title }} Poster" class="w-full h-auto rounded">
                                    @else
                                        <img src="/assets/posters/no_poster.png" alt="{{ $movie->title }} Poster" class="w-full h-auto rounded">
                                    @endif
                                </div>

                                <h2 class="text-lg font-bold mb-1 text-center">
                                    <a href="{{ route('movies.show', $movie->id) }}" class="text-red-400 hover:text-red-500 underline">
                                        {{ $movie->title }}
                                    </a>
                                </h2>

                                <p class="mb-1">Release Year: {{ \Carbon\Carbon::parse($movie->release_date)->format('Y') }}</p>

                                <p class="mb-2">
                                    Rating: {{ $movie->rating }}
                                    <span class="text-yellow-400">
                                        @for ($i = 0; $i < floor($movie->rating); $i++)
                                            &#9733;
                                        @endfor
                                        @if ($movie->rating - floor($movie->rating) >= 0.5)
                                            &#9734;
                                        @endif
                                    </span>
                                </p>

                                <div class="flex flex-wrap justify-center gap-3 mt-2">
                                    <a href="{{ route('movies.show', $movie->id) }}" class="text-blue-400 hover:text-blue-500 underline">
                                        View
                                    </a>

                                     <a href="{{ route('movies.edit',$movie->id) }}"
                                    class="text-yellow-400 hover:text-yellow-500 underline">Edit</a>

                                    <form action="{{ route('movies.destroy', $movie->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="text-red-400 hover:text-red-500 underline"
                                            onclick="return confirm('Are you sure you want to delete this movie?')"
                                        >
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>


    <!-- Inline Scripts -->
    <script>
       
        // Search Filter
        document.getElementById('searchInput').addEventListener('keyup', e => {
            const filter = e.target.value.toLowerCase();
            document.querySelectorAll('.grid > div').forEach(card => {
                const title = card.querySelector('h2')?.textContent.toLowerCase() || '';
                card.style.display = title.includes(filter) ? '' : 'none';
            });
        });

        // Add Movie Submit
        document.getElementById('addMovieForm').addEventListener('submit', async e => {
            e.preventDefault();
            const formData = new FormData(e.target);
            const res = await fetch('{{ route("movies.store") }}', {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: formData
            });
            if (res.ok) location.reload();
            else alert('Error adding movie.');
        });

        // Edit Movie Submit
        document.getElementById('editMovieForm').addEventListener('submit', async e => {
            e.preventDefault();
            const id = document.getElementById('edit_movie_id').value;
            const formData = new FormData(e.target);
            formData.append('_method', 'PUT');
            const res = await fetch(`/movies/${id}`, {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
                body: formData
            });
            if (res.ok) location.reload();
            else alert('Error updating movie.');
        });
    </script>
</x-app-layout>
