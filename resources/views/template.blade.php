<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>RSHP Universitas Airlangga</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <nav>
    <a href="{{ url('/home') }}">Home</a> |
    <a href="{{ url('/layanan') }}">Layanan</a> |
    <a href="{{ url('/struktur') }}">Struktur</a> |
    <a href="{{ url('/kontak') }}">Kontak</a> |
    <a href="{{ url('/login') }}">Login</a>
  </nav>

  <div class="container">
    @yield('content')
  </div>
</body>
</html>
