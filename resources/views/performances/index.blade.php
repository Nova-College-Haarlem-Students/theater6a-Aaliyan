<x-layout title="All Performances">

    <h1>All Performances</h1>
    <a href="{{ route('performances.create') }}">Create Performance</a>

    <form action="{{ route('performances.index') }}" method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search performances..."
            value="{{ request('search') }}"
        >

        <button type="submit">Search</button>
    </form>

    @foreach ($performances as $performance)

        <h2>
            <a href="{{ route('performances.show', $performance) }}">
                {{ $performance->title }}
            </a>
        </h2>

        <p>Genre: {{ $performance->genre->name }}</p>

        <p>
            Price: €{{ number_format($performance->ticket_price_cents / 100, 2) }}
        </p>

    @endforeach

    {{ $performances->links() }}

</x-layout>
