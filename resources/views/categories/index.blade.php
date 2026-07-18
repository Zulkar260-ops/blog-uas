@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <h2>📂 Daftar Kategori</h2>

    <a href="{{ route('categories.create') }}" class="btn btn-primary">
        + Tambah Kategori
    </a>

</div>

<table class="table table-bordered table-striped table-hover shadow">

    <thead class="table-dark">
        <tr>
            <th width="60">No</th>
            <th>Nama</th>
            <th>Slug</th>
            <th>Deskripsi</th>
            <th width="170">Aksi</th>
        </tr>
    </thead>

    <tbody>

    @foreach($categories as $category)

        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $category->name }}</td>
            <td>{{ $category->slug }}</td>
            <td>{{ $category->description }}</td>

            <td>

                <a href="{{ route('categories.edit',$category->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('categories.destroy',$category->id) }}"
                      method="POST"
                      class="d-inline">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus kategori ini?')">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

@endsection