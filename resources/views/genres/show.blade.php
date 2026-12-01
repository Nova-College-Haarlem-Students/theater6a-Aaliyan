<x-layout title="{{ $genre->name }}">

    <h1>{{ $genre->name }}</h1>

    <p>{{ $genre->description }}</p>

    <h2>Performances in this genre</h2>

    @foreach ($genre->performances as $performance)

        <p>
            <a href="{{ route('performances.show', $performance) }}">
                {{ $performance->title }}
            </a>
        </p>

    @endforeach

    <p>
        <a href="{{ route('genres.index') }}">Back to genres</a>
    </p>

</x-layout>
