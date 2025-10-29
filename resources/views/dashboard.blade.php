<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Perpustakaan</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
</head>
<body>
    <h2>Selamat Datang di Dashboard Perpustakaan</h2>
    <p>Anda login sebagai: {{ Auth::user()->name }}</p>
    <a href="/logout">Logout</a>
</body>
</html>

