@csrf
<div class="row">
    <div class="col-lg-8">
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $article->title ?? '') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $article->slug ?? '') }}" placeholder="Otomatis dari judul">
        </div>
        <div class="mb-3">
            <label class="form-label">Ringkasan</label>
            <textarea name="excerpt" class="form-control" rows="3">{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Konten</label>
            <textarea name="content" id="content-editor" class="form-control" rows="14">{{ old('content', $article->content ?? '') }}</textarea>
            <div class="invalid-feedback d-block" id="content-editor-error" style="display: none !important;">
                Konten wajib diisi.
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
                @foreach(['draft' => 'Draft', 'published' => 'Published'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $article->status ?? 'draft') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="category_id" class="form-select">
                <option value="">Tanpa kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Thumbnail Artikel</label>
            @if(($article ?? null)?->featuredMedia?->url)
                <div class="mb-2">
                    <img src="{{ $article->featuredMedia->url }}" alt="{{ $article->title }}" class="img-thumbnail" style="max-width: 100%; aspect-ratio: 16 / 9; object-fit: cover;">
                </div>
            @endif
            <input type="file" name="thumbnail" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
            <small class="text-muted d-block mt-1">Thumbnail terpisah untuk landing page, daftar artikel, dan bagian atas detail artikel. Gambar dalam konten tetap diupload dari editor.</small>
        </div>
        <div class="article-form-actions d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('articles.index') }}" class="btn btn-light">Batal</a>
        </div>
    </div>
</div>

@push('js')
<script src="{{ asset('assets/libs/tinymce/tinymce.min.js') }}"></script>
<script>
    if (window.tinymce) {
        tinymce.init({
            selector: '#content-editor',
            license_key: 'gpl',
            base_url: '{{ asset('assets/libs/tinymce') }}',
            suffix: '.min',
            height: 520,
            menubar: false,
            branding: false,
            promotion: false,
            convert_urls: false,
            relative_urls: false,
            remove_script_host: false,
            object_resizing: 'img',
            automatic_uploads: true,
            paste_data_images: true,
            image_advtab: true,
            image_caption: true,
            image_dimensions: true,
            plugins: 'advlist autolink autoresize code image link lists media table',
            toolbar: [
                'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify',
                'bullist numlist outdent indent | link image media table | code'
            ].join(' | '),
            content_style: [
                'body { font-family: Inter, Arial, sans-serif; font-size: 14px; line-height: 1.7; }',
                'img { max-width: 100%; height: auto; }',
                'figure { margin: 1rem 0; }'
            ].join(''),
            images_upload_handler: function(blobInfo, progress) {
                return new Promise(function(resolve, reject) {
                    const data = new FormData();
                    data.append('upload', blobInfo.blob(), blobInfo.filename());

                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', '{{ route('media.editor-upload') }}', true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                    xhr.responseType = 'json';

                    xhr.upload.onprogress = function(event) {
                        if (event.lengthComputable) {
                            progress(event.loaded / event.total * 100);
                        }
                    };

                    xhr.onerror = function() {
                        reject('Upload gambar gagal.');
                    };

                    xhr.onload = function() {
                        if (xhr.status < 200 || xhr.status >= 300) {
                            reject(xhr.response?.message || 'Upload gambar gagal.');
                            return;
                        }

                        const url = xhr.response?.location || xhr.response?.url;

                        if (!url) {
                            reject('Response upload gambar tidak valid.');
                            return;
                        }

                        resolve(url);
                    };

                    xhr.send(data);
                });
            },
            setup: function(editor) {
                const form = document.querySelector('#content-editor').closest('form');
                const error = document.querySelector('#content-editor-error');

                form.addEventListener('submit', function(event) {
                    editor.save();

                    if (!editor.getContent().trim()) {
                        event.preventDefault();
                        error.style.setProperty('display', 'block', 'important');
                        editor.focus();
                        return;
                    }

                    error.style.setProperty('display', 'none', 'important');
                });
            }
        });
    }
</script>
@endpush
