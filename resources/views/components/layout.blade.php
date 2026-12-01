
<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
</head>
<body>

    <nav>
        <a href="/performances">Performances</a>
        <a href="/genres">Genres</a>
    </nav>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    {{ $slot }}

</body>
</html>
