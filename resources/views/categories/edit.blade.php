@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning">
        <h4 class="mb-0">✏️ Edit Kategori</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('categories.update',$category->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Kategori</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ $category->name }}">
            </div>

            <div class="mb-3">
                <label>Slug</label>
                <input
                    type="text"
                    name="slug"
                    class="form-control"
                    value="{{ $category->slug }}">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    class="form-control">{{ $category->description }}</textarea>
            </div>

            <button class="btn btn-warning">
                Update
            </button>

            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@endsection