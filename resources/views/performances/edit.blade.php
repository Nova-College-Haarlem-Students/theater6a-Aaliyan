
<x-layout title="Edit Performance">

    <h1>Edit Performance</h1>

    <form action="{{ route('performances.update', $performance) }}" method="POST">

        @csrf
        @method('PUT')

        <p>Title</p>
        <input type="text" name="title" value="{{ old('title', $performance->title) }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <p>Genre</p>
        <select name="genre_id">
            @foreach ($genres as $genre)
                <option value="{{ $genre->id }}"
                    {{ old('genre_id', $performance->genre_id) == $genre->id ? 'selected' : '' }}>
                    {{ $genre->name }}
                </option>
            @endforeach
        </select>
        @error('genre_id')
            <p>{{ $message }}</p>
        @enderror

        <p>Makers</p>
        <input type="text" name="makers" value="{{ old('makers', $performance->makers) }}">
        @error('makers')
            <p>{{ $message }}</p>
        @enderror

        <p>Description</p>
        <textarea name="description">{{ old('description', $performance->description) }}</textarea>
        @error('description')
            <p>{{ $message }}</p>
        @enderror

        <p>Duration in minutes</p>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $performance->duration_minutes) }}">
        @error('duration_minutes')
            <p>{{ $message }}</p>
        @enderror

        <p>Minimum age</p>
        <input type="number" name="minimum_age" value="{{ old('minimum_age', $performance->minimum_age) }}">
        @error('minimum_age')
            <p>{{ $message }}</p>
        @enderror

        <p>Ticket price in euros</p>
        <input type="number" step="0.01" name="ticket_price"
            value="{{ old('ticket_price', number_format($performance->ticket_price_cents / 100, 2, '.', '')) }}">
        @error('ticket_price')
            <p>{{ $message }}</p>
        @enderror

        <br>

        <button type="submit">Save Changes</button>

    </form>

    <p>
        <a href="{{ route('performances.show', $performance) }}">Cancel</a>
    </p>

</x-layout>
