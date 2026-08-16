<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Guru BK</title>
</head>
<body>
    <h1>Halo, {{ auth()->user()->name }}</h1>
    <p>Role: {{ auth()->user()->role }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>