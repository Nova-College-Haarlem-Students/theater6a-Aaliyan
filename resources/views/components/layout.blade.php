@props(['title' => 'Theater De Coulisse'])

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/css/app.css">
    <title>{{ $title }}</title>
</head>
<body>
    <header>
        <h1>Theater De Coulisse</h1>
        <nav>
            <a href="/">Home</a>
            <a href="/performances">Performances</a>
            <a href="/genres">Genres</a>
        </nav>
        <hr>
    </header>
    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

    <main>
        {{ $slot }}
    </main>
   

    <hr>
    <footer>
        <p>&copy; {{ date('Y') }} Theater De Coulisse</p>
    </footer>
</body>
</html>