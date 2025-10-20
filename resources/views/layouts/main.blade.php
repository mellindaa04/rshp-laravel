<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSHP Universitas Airlangga</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ url('/home') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Logo" width="40" class="me-2">
      RSHP UNAIR
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ url('/home') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/layanan') }}">Layanan</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/struktur') }}">Struktur</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/kontak') }}">Kontak</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/login') }}">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<main class="container py-5">
  @yield('content')
</main>

<footer class="text-center text-white bg-dark py-3">
  <small>© 2025 RSHP Universitas Airlangga</small>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>