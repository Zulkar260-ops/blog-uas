@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>📰 Daftar Artikel</h2>

    <a href="{{ route('articles.create') }}" class="btn btn-primary">
        + Tambah Artikel
    </a>

</div>

<table class="table table-bordered table-striped table-hover shadow">

    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Thumbnail</th>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    @forelse($articles as $article)

        <tr>

            <td>{{ $loop->iteration }}</td>

            <td>
    @if($article->thumbnail)
        <img src="{{ asset('storage/'.$article->thumbnail) }}"
             width="80"
             class="img-thumbnail">
    @else
        Tidak ada
    @endif
</td>

            <td>{{ $article->title }}</td>

            <td>{{ $article->category->name ?? '-' }}</td>

            <td>{{ ucfirst($article->status) }}</td>

            <td>

                <a href="{{ route('articles.edit',$article->id) }}"
                    class="btn btn-warning btn-sm">

                    Edit

                </a>

                <form action="{{ route('articles.destroy',$article->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus artikel ini?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @empty

        <tr>

            <td colspan="5" class="text-center">

                Belum ada artikel.

            </td>

        </tr>

    @endforelse

    </tbody>

</table>

@endsection