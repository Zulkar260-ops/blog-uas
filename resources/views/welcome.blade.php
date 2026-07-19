<!DOCTYPE html>
@php
    use Illuminate\Support\Str;
@endphp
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

        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            📚 Blog UAS
        </a>

        <div>

            @auth
                <a href="{{ route('articles.index') }}"
                   class="btn btn-outline-light btn-sm">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-outline-light btn-sm me-2">
                    Login
                </a>

                 <a href="{{ route('register') }}"
       class="btn btn-success btn-sm">
        Register
    </a>
            @endauth

        </div>

    </div>
</nav>

<div class="container mt-5">

    <h2 class="mb-4">
        📰 Artikel Terbaru
        
        <form method="GET" action="{{ route('home') }}" class="mb-4">

    <div class="row">

        <div class="col-md-5">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Cari judul artikel..."
                value="{{ request('search') }}">
        </div>

        <div class="col-md-4">

            <select
                name="category"
                class="form-select">

                <option value="">
                    Semua Kategori
                </option>

                @foreach($categories as $category)

                    <option
                        value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>

                @endforeach

            </select>

        </div>

        <div class="col-md-3">

            <button class="btn btn-primary w-100">

                Cari

            </button>

        </div>

    </div>

</form>
    </h2>

    @if($articles->count())

    <div class="row">

        @foreach($articles as $article)

            <div class="col-md-4 mb-4">

                <div class="card shadow-sm h-100">

                    @if($article->thumbnail)

                        <img src="{{ asset('storage/' . $article->thumbnail) }}"
                             class="card-img-top"
                             style="height:220px; object-fit:cover;">

                    @endif

                    <div class="card-body">

                        <h5 class="card-title">
                            {{ $article->title }}
                        </h5>

                        <p class="text-muted mb-1">
                            <strong>Kategori:</strong>
                            {{ $article->category->name }}
                        </p>

                        <p class="text-muted">
                            <strong>Penulis:</strong>
                            {{ $article->user->name }}
                        </p>

                        <p class="text-muted mb-2">
                        <strong>Tanggal:</strong>
                        {{ $article->created_at->format('d M Y') }}
                        </p>

                        <p>
                           {{ Str::limit(strip_tags($article->content), 100) }}
                        </p>

                        <a href="{{ route('articles.public.show', $article) }}"
                           class="btn btn-primary btn-sm">

                           Baca Selengkapnya

                        </a>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

@else

    <div class="alert alert-info">

        Belum ada artikel yang dipublikasikan.

    </div>

@endif

</div>

</body>
</html>