<x-layout title="{{ $performance->title }}">

    <h1>{{ $performance->title }}</h1>

    <p>Genre: 
        <a href="{{ route('genres.show', $performance->genre) }}">
            {{ $performance->genre->name }}
        </a>
    </p>

    <p>Makers: {{ $performance->makers }}</p>

    <p>Description: {{ $performance->description }}</p>

    <p>Duration: {{ $performance->duration_minutes }} minutes</p>

    <p>Minimum age: {{ $performance->minimum_age ?? 'No minimum age' }}</p>

    <p>
        Ticket price: €{{ number_format($performance->ticket_price_cents / 100, 2) }}
    </p>

    <h2>Show dates</h2>

    @foreach ($performance->showDates as $showDate)

        <p>
            {{ $showDate->date }} at {{ $showDate->start_time }}

            @if ($showDate->sold_out)
                - Sold out
            @else
                - Tickets available
            @endif
        </p>

    @endforeach

    <p>
        <a href="{{ route('performances.index') }}">Back to performances</a>
    </p>

</x-layout>
