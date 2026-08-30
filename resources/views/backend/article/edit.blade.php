@extends('backend.layouts.master')

@section('content')
<div class="container py-4" style="max-width: 800px;">
    <h2 class="mb-4">Edit Artikel</h2>

    <form action="{{ route('admin.articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label font-weight-bold">Judul Artikel</label>
            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $article->title) }}" required>
            @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Ringkasan (Excerpt)</label>
            <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Isi Artikel (Konten)</label>
            <textarea name="content" class="form-control @error('content') is-invalid @enderror" rows="8" required>{{ old('content', $article->content) }}</textarea>
            @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Thumbnail Baru (Opsional)</label>
                <input type="file" name="thumbnail" class="form-control @error('thumbnail') is-invalid @enderror" accept="image/*">
                @if($article->thumbnail)
                    <div class="mt-2">
                        <small class="text-muted d-block">Thumbnail Saat Ini:</small>
                        <img src="{{ asset('storage/' . $article->thumbnail) }}" width="80" class="rounded mt-1">
                    </div>
                @endif
                @error('thumbnail') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Status Publikasi</label>
                <select name="status" class="form-select">
                    <option value="published" {{ old('status', $article->status) == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ old('status', $article->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="{{ route('admin.articles.index') }}" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui Artikel</button>
        </div>
    </form>
</div>
@endsection