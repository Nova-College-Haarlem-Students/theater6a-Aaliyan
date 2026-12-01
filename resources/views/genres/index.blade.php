<x-layout title="All Genres">

    <h1>All Genres</h1>

    @foreach ($genres as $genre)

        <h2>
            <a href="{{ route('genres.show', $genre) }}">
                {{ $genre->name }}
            </a>
        </h2>

        <p>Performances: {{ $genre->performances_count }}</p>

    @endforeach

</x-layout>
