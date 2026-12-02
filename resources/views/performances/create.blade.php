<x-layout title="Create Performance">

    <h1>Create a Performance</h1>

    <form action="{{ route('performances.store') }}" method="POST">

        @csrf

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror

        <br>

        
<label>Genre</label>

<select name="genre_id">
    <option value="">Choose a genre</option>

    @foreach ($genres as $genre)
        <option value="{{ $genre->id }}"
            {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
            {{ $genre->name }}
        </option>
    @endforeach
</select>

@error('genre_id')
    <p>{{ $message }}</p>
@enderror


        <br>

        <label>Makers</label>
        <input type="text" name="makers" value="{{ old('makers') }}">
        @error('makers')
            <p>{{ $message }}</p>
        @enderror

        <br>

        <label>Description</label>
        <textarea name="description">{{ old('description') }}</textarea>
        @error('description')
            <p>{{ $message }}</p>
        @enderror

        <br>

        <label>Duration in minutes</label>
        <input type="number" name="duration_minutes" value="{{ old('duration_minutes') }}">
        @error('duration_minutes')
            <p>{{ $message }}</p>
        @enderror

        <br>

        <label>Minimum age</label>
        <input type="number" name="minimum_age" value="{{ old('minimum_age') }}">
        @error('minimum_age')
            <p>{{ $message }}</p>
        @enderror

        <br>

        <label>Ticket price in euros</label>
        <input type="number" step="0.01" name="ticket_price" value="{{ old('ticket_price') }}">
        @error('ticket_price')
            <p>{{ $message }}</p>
        @enderror

        <br>

        <button type="submit">Create Performance</button>

    </form>

</x-layout>
