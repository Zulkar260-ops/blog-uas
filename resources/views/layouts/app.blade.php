<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog UAS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            📚 Blog UAS
        </a>

        <div class="d-flex align-items-center">

    <a href="{{ route('articles.index') }}"
       class="btn btn-outline-light btn-sm me-2">
        Artikel
    </a>

    <a href="{{ route('categories.index') }}"
       class="btn btn-outline-light btn-sm me-3">
        Kategori
    </a>

    @auth

        <span class="text-white me-3">
            👤 {{ Auth::user()->name }}
        </span>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button class="btn btn-danger btn-sm">
                Logout
            </button>

        </form>

    @endauth

</div>

    </div>
</nav>

<div class="container mt-5">

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            {{ session('success') }}

            <button>
                type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    @yield('content')

</div>

</body>
</html>