<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            📚 Blog UAS
        </a>

        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">
            ← Kembali
        </a>

    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow">

        @if($article->thumbnail)
            <img src="{{ asset('storage/' . $article->thumbnail) }}"
                 class="card-img-top"
                 style="max-height:450px; object-fit:cover;">
        @endif

        <div class="card-body">

            <h2>{{ $article->title }}</h2>

            <hr>

            <p>
                <strong>Kategori :</strong>
                {{ $article->category->name }}
            </p>

            <p>
                <strong>Penulis :</strong>
                {{ $article->user->name }}
            </p>

            <p>
    <strong>Tanggal :</strong>
    {{ $article->created_at->format('d M Y') }}
</p>

            <p>
                <strong>Status :</strong>
                {{ $article->status }}
            </p>

            <hr>

            <div style="text-align: justify;">
                {!! $article->content !!}
            </div>

        </div>

    </div>

</div>

</body>
</html>