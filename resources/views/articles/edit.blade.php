@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-warning text-dark">
        <h4>✏️ Edit Artikel</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('articles.update', $article->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul</label>

                <input type="text"
                       name="title"
                       class="form-control"
                       value="{{ $article->title }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>

                <select name="category_id"
                        class="form-select"
                        required>

                    @foreach($categories as $category)

                        <option value="{{ $category->id }}"
                            {{ $article->category_id == $category->id ? 'selected' : '' }}>

                            {{ $category->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">Thumbnail Baru</label>

                <input type="file"
                       name="thumbnail"
                       class="form-control">

            </div>

            <div class="mb-3">

                <label class="form-label">Isi Artikel</label>

                <textarea id="content"
          name="content"
          rows="5"
          class="form-control">{{ $article->content }}</textarea>

            </div>

            <div class="mb-3">

                <label class="form-label">Status</label>

                <select name="status"
                        class="form-select">

                    <option value="draft"
                        {{ $article->status == 'draft' ? 'selected' : '' }}>

                        Draft

                    </option>

                    <option value="published"
                        {{ $article->status == 'published' ? 'selected' : '' }}>

                        Published

                    </option>

                </select>

            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('articles.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </form>

    </div>

</div>

<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

<script>
ClassicEditor
    .create(document.querySelector('#content'))
    .then(editor => {

        document.querySelector('form').addEventListener('submit', function () {
            editor.updateSourceElement();
        });

    })
    .catch(error => {
        console.error(error);
    });
</script>
@endsection