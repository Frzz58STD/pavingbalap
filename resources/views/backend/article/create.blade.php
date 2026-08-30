@extends('backend.layouts.master')

@section('title', 'Tambah Artikel Baru')

@push('styles')
{{-- Summernote CSS via CDN --}}
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<style>
    /* Card Container Dark Modern */
    .custom-card {
        background: #2a2e39;
        border: 1px solid rgba(255, 255, 255, 0.05);
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
    }

    /* Form Label Styling */
    .form-label-custom {
        color: #94a3b8;
        font-weight: 700;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        margin-bottom: 8px;
        display: block;
    }

    /* Dark Input & Select Controls */
    .form-control-dark, .form-select-dark {
        background-color: rgba(0, 0, 0, 0.25) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #f8fafc !important;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .form-control-dark:focus, .form-select-dark:focus {
        border-color: #38bdf8 !important;
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15) !important;
        background-color: rgba(0, 0, 0, 0.35) !important;
    }
    .form-control-dark::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }
    .form-select-dark option {
        background-color: #2a2e39;
        color: #ffffff;
    }

    /* Input Group Prefix Dark */
    .input-group-text-dark {
        background-color: rgba(0, 0, 0, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-right: none;
        color: #64748b;
        font-size: 13px;
        border-top-left-radius: 10px;
        border-bottom-left-radius: 10px;
    }
    .input-group .form-control-dark {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
    }

    /* Modern Drag & Drop File Area */
    .file-drop-area {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 28px 20px;
        border: 2px dashed rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        background: rgba(0, 0, 0, 0.2);
        transition: all 0.2s ease;
        cursor: pointer;
        text-align: center;
    }
    .file-drop-area:hover, .file-drop-area.dragover {
        border-color: #38bdf8;
        background: rgba(56, 189, 248, 0.05);
    }
    .file-drop-input {
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 100%;
        opacity: 0;
        cursor: pointer;
    }

    /* Image Preview Modern Box */
    .preview-wrapper {
        position: relative;
        display: none;
        margin-top: 12px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
        background: #1e293b;
    }
    .preview-wrapper img {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        display: block;
    }
    .btn-remove-preview {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(239, 68, 68, 0.85);
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background 0.2s;
    }
    .btn-remove-preview:hover {
        background: #ef4444;
    }

    /* Primary Modern Action Button */
    .btn-gradient-primary {
        background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 10px;
        padding: 12px;
        transition: opacity 0.2s ease, transform 0.1s ease;
    }
    .btn-gradient-primary:hover {
        opacity: 0.92;
        color: #fff;
    }
    .btn-gradient-primary:active {
        transform: scale(0.98);
    }

    /* Summernote Dark Theme Adjustments */
    .note-editor.note-frame {
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 10px !important;
        overflow: hidden;
    }
    .note-toolbar {
        background-color: #1e293b !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    .note-btn {
        background-color: rgba(255, 255, 255, 0.05) !important;
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        color: #e2e8f0 !important;
    }
    .note-btn:hover {
        background-color: rgba(255, 255, 255, 0.15) !important;
        color: #ffffff !important;
    }
    .note-editable {
        background-color: rgba(0, 0, 0, 0.25) !important;
        color: #f8fafc !important;
        min-height: 320px;
    }
    .note-statusbar {
        background-color: #1e293b !important;
    }

    /* Validation Feedback Modern */
    .invalid-feedback-modern {
        color: #f87171;
        font-size: 12px;
        margin-top: 6px;
        display: block;
    }
</style>
@endpush

@section('content')

{{-- Header Page --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h3 class="font-weight-bold mb-1 text-white">Tambah Artikel Baru</h3>
        <p class="text-muted mb-0">Tulis dan publikasikan konten edukasi atau promosi produk untuk pelanggan.</p>
    </div>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-light px-3 py-2" style="border-radius: 8px; font-size: 13px;">
        <i class="mdi mdi-arrow-left me-1"></i> Kembali ke Daftar
    </a>
</div>

{{-- Global Error Alert --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show border-0 text-white mb-4 p-3" role="alert" style="background: rgba(239, 68, 68, 0.15); border-left: 4px solid #ef4444 !important; border-radius: 10px;">
        <div class="d-flex align-items-center mb-2 font-weight-bold" style="color: #f87171;">
            <i class="mdi mdi-alert-circle-outline me-2 fs-5"></i>
            <span>Terjadi kesalahan saat pengisian form:</span>
        </div>
        <ul class="mb-0 ps-4 small" style="color: #fca5a5;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row g-4">
        {{-- KOLOM KIRI (KONTEN UTAMA) --}}
        <div class="col-lg-8">
            <div class="custom-card p-4">
                
                {{-- JUDUL ARTIKEL --}}
                <div class="mb-4">
                    <label class="form-label-custom">Judul Artikel <span class="text-danger">*</span></label>
                    <input type="text" 
                           name="title" 
                           id="articleTitle"
                           class="form-control form-control-dark @error('title') is-invalid @enderror" 
                           value="{{ old('title') }}" 
                           placeholder="Contoh: Mengapa Paving Block Kerap Ringan Menjadi Pilihan Utama?" 
                           required>
                    @error('title')
                        <div class="invalid-feedback-modern"><i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- SLUG URL (AUTO GENERATED) --}}
                <div class="mb-4">
                    <label class="form-label-custom">Slug (URL SEO)</label>
                    <div class="input-group">
                        <span class="input-group-text input-group-text-dark">.../articles/</span>
                        <input type="text" 
                               name="slug" 
                               id="articleSlug"
                               class="form-control form-control-dark @error('slug') is-invalid @enderror" 
                               value="{{ old('slug') }}" 
                               placeholder="nama-slug-artikel-otomatis" 
                               readonly>
                    </div>
                    <small class="text-muted mt-1 d-block" style="font-size: 11px;">Slug dibuat otomatis berdasarkan judul untuk keperluan SEO.</small>
                    @error('slug')
                        <div class="invalid-feedback-modern"><i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- RINGKASAN / EXCERPT --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label-custom mb-0">Ringkasan Singkat (Excerpt)</label>
                        <span id="charCounter" class="text-muted small" style="font-size: 11px;">0 / 200 Karakter</span>
                    </div>
                    <textarea name="excerpt" 
                              id="articleExcerpt"
                              class="form-control form-control-dark @error('excerpt') is-invalid @enderror" 
                              rows="3" 
                              maxlength="200"
                              placeholder="Tuliskan 1-2 kalimat deskripsi menarik untuk pratinjau artikel di halaman depan...">{{ old('excerpt') }}</textarea>
                    @error('excerpt')
                        <div class="invalid-feedback-modern"><i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- ISI ARTIKEL (SUMMERNOTE WYSIWYG) --}}
                <div class="mb-0">
                    <label class="form-label-custom">Isi Artikel (Konten Lengkap) <span class="text-danger">*</span></label>
                    <textarea name="content" 
                              id="summernote"
                              class="form-control form-control-dark @error('content') is-invalid @enderror" 
                              required>{{ old('content') }}</textarea>
                    @error('content')
                        <div class="invalid-feedback-modern"><i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- KOLOM KANAN (META & PUBLIKASI) --}}
        <div class="col-lg-4">
            
            {{-- CARD THUMBNAIL --}}
            <div class="custom-card p-4 mb-4">
                <h6 class="text-white font-weight-bold mb-3 border-bottom border-secondary border-opacity-10 pb-2">
                    <i class="mdi mdi-image-outline me-1 text-info"></i> Sampul Artikel
                </h6>
                
                <div class="file-drop-area" id="dropArea">
                    <i class="mdi mdi-cloud-upload-outline display-4 text-muted mb-2"></i>
                    <span class="text-light small font-weight-medium d-block">Klik atau tarik gambar ke sini</span>
                    <span class="text-muted" style="font-size: 10px;">Format: JPG, PNG, WEBP (Maks: 2MB)</span>
                    <input type="file" 
                           name="thumbnail" 
                           id="thumbnailInput" 
                           class="file-drop-input @error('thumbnail') is-invalid @enderror" 
                           accept="image/*">
                </div>
                
                @error('thumbnail')
                    <div class="invalid-feedback-modern"><i class="mdi mdi-alert-circle-outline me-1"></i>{{ $message }}</div>
                @enderror

                {{-- Live Preview Image --}}
                <div class="preview-wrapper" id="previewWrapper">
                    <button type="button" class="btn-remove-preview" id="btnRemoveImage" title="Hapus Gambar">
                        <i class="mdi mdi-close"></i>
                    </button>
                    <img id="imagePreview" src="#" alt="Pratinjau Thumbnail">
                </div>
            </div>

            {{-- CARD PENGATURAN PUBLIKASI --}}
            <div class="custom-card p-4 mb-4">
                <h6 class="text-white font-weight-bold mb-3 border-bottom border-secondary border-opacity-10 pb-2">
                    <i class="mdi mdi-tune-vertical me-1 text-info"></i> Pengaturan Konten
                </h6>

                {{-- KATEGORI --}}
                <div class="mb-3">
                    <label class="form-label-custom">Kategori Artikel</label>
                    <select name="category" class="form-select form-select-dark">
                        <option value="Edukasi Produk" {{ old('category') == 'Edukasi Produk' ? 'selected' : '' }}>📘 Edukasi Produk</option>
                        <option value="Konstruksi & Paving" {{ old('category') == 'Konstruksi & Paving' ? 'selected' : '' }}>🏗️ Konstruksi & Paving</option>
                        <option value="Tips & Perawatan" {{ old('category') == 'Tips & Perawatan' ? 'selected' : '' }}>💡 Tips & Perawatan</option>
                        <option value="Berita & Kegiatan" {{ old('category') == 'Berita & Kegiatan' ? 'selected' : '' }}>📰 Berita & Kegiatan</option>
                    </select>
                </div>

                {{-- STATUS PUBLIKASI --}}
                <div class="mb-3">
                    <label class="form-label-custom">Status Terbit</label>
                    <select name="status" class="form-select form-select-dark">
                        <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>🟢 Published (Langsung Terbit)</option>
                        <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>🟡 Draft (Simpan Konsep)</option>
                    </select>
                </div>

                {{-- ARTIKEL UNGGULAN (FEATURED TOGGLE) --}}
                <div class="mb-3 p-3 rounded" style="background: rgba(0, 0, 0, 0.2); border: 1px solid rgba(255, 255, 255, 0.05);">
                    <div class="form-check form-switch m-0 d-flex align-items-center justify-content-between ps-0">
                        <label class="form-check-label text-light small font-weight-bold" for="isFeatured">
                            ⭐ Artikel Unggulan / Headline
                        </label>
                        <input class="form-check-input ms-0" type="checkbox" name="is_featured" value="1" id="isFeatured" {{ old('is_featured') ? 'checked' : '' }} style="cursor: pointer;">
                    </div>
                </div>

                {{-- META KEYWORDS (SEO OPSIONAL) --}}
                <div class="mb-2">
                    <label class="form-label-custom">Kata Kunci / Tags (SEO)</label>
                    <input type="text" 
                           name="tags" 
                           class="form-control form-control-dark" 
                           value="{{ old('tags') }}" 
                           placeholder="paving block, konstruksi, carport">
                    <small class="text-muted mt-1 d-block" style="font-size: 11px;">Pisahkan dengan tanda koma (,)</small>
                </div>
            </div>

            {{-- CARD TOMBOL AKSI --}}
            <div class="custom-card p-4">
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-gradient-primary">
                        <i class="mdi mdi-content-save-check-outline me-1"></i> Simpan & Terbitkan
                    </button>
                    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary py-2.5" style="border-radius: 10px; font-weight: 500;">
                        Batal
                    </a>
                </div>
            </div>

        </div>
    </div>
</form>

@endsection

@push('scripts')
{{-- Summernote JS via CDN --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Inisialisasi Summernote WYSIWYG
        $('#summernote').summernote({
            placeholder: 'Tuliskan isi artikel lengkap di sini...',
            tabsize: 2,
            height: 350,
            toolbar: [
                ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        const titleInput = document.getElementById('articleTitle');
        const slugInput = document.getElementById('articleSlug');
        const excerptInput = document.getElementById('articleExcerpt');
        const charCounter = document.getElementById('charCounter');
        const thumbnailInput = document.getElementById('thumbnailInput');
        const dropArea = document.getElementById('dropArea');
        const previewWrapper = document.getElementById('previewWrapper');
        const imagePreview = document.getElementById('imagePreview');
        const btnRemoveImage = document.getElementById('btnRemoveImage');

        // 1. Auto Generate Slug dari Judul
        titleInput.addEventListener('input', function () {
            const title = this.value;
            const slug = title.toLowerCase()
                .replace(/[^a-z0-9 -]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
            slugInput.value = slug;
        });

        // 2. Character Counter Excerpt
        excerptInput.addEventListener('input', function () {
            const len = this.value.length;
            charCounter.textContent = `${len} / 200 Karakter`;
        });

        // 3. Live Image Preview & Remove
        thumbnailInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imagePreview.src = e.target.result;
                    previewWrapper.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        });

        btnRemoveImage.addEventListener('click', function () {
            thumbnailInput.value = '';
            imagePreview.src = '#';
            previewWrapper.style.display = 'none';
        });

        // 4. Drag & Drop Visual Effects
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropArea.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => {
                e.preventDefault();
                dropArea.classList.remove('dragover');
            }, false);
        });
    });
</script>
@endpush