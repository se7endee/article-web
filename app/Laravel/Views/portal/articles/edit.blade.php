@extends('portal._layout.main')

@section('content')
    <form method="POST" action="" enctype="multipart/form-data"
        onsubmit="return confirm('Are you sure you want to update this section?');">
        @csrf
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('portal.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('portal.article.index') }}">Article</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <div class="page-head">
            <div>
                <h1 class="page-title">Article Page Section</h1>
                <p class="page-date">{{ now()->format('l, j F Y') }}</p>

            </div>
            <div class="">
                <button type="submit" class="btn-primary-ink">Update Article</button>
                <button type="submit" form="delete-section-form" class="btn-primary-ink-danger">Delete Article</button>
            </div>
        </div>

        <div>
            <label for="image" class="form-label-ink fs-6 @error('image') text-danger @enderror mb-2 mx-1">Article
                Thumbnail:</label>
            <div class="form-field">

                <input name="image" type="file" id="image" class="d-none" accept="image/png,image/jpeg,image/webp">

                <label for="image" id="image-dropzone" tabindex="0"
                    class="image-dropzone @error('image') is-invalid @enderror">
                    <i class="bi bi-cloud-arrow-up dz-icon"></i>
                    <span class="dz-title">Click to upload or drag and drop</span>
                    <span class="dz-hint">JPG, PNG or WEBP · Max 5 MB</span>
                </label>

                <div id="image-preview" class="image-preview d-none">
                    <div class="image-preview-frame">
                        <img id="preview-img" alt="Selected image preview">
                    </div>
                    <div class="image-preview-bar">
                        <div class="min-w-0">
                            <div class="image-preview-name" id="preview-name"></div>
                            <div class="image-preview-meta" id="preview-meta"></div>
                        </div>
                        <button type="button" id="remove-image" class="btn-remove-image">
                            <i class="bi bi-x-lg"></i> Remove
                        </button>
                    </div>
                </div>

                @error('image')
                    <div id="image-server-error" class="small text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <br>

        <div class="form-row-in">
            <label for="title" class="form-label-ink fs-6  @error('title') text-danger @enderror  mb-2 mx-1">Article
                Title:</label>
            <div class="form-field">
                <input name="title" type="text" id="title"
                    class="form-control field-control @error('title') is-invalid @enderror"
                    value="{{ old('title', $record->title) }}">
                @error('title')
                    <div class="small text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <br>
        <label class="form-label-ink fs-6 mb-2 mx-1  @error('content') text-danger @enderror p-0">Article Content:</label>
        <div id="editor">
            <textarea class="form-control editor" name="content">{!! old('content', $record->content) !!}</textarea>
            @error('content')
                <div class="small text-danger">{{ $message }}</div>
            @enderror
        </div>
    </form>
    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this?');"
        id="delete-section-form">
        @csrf
        @method('DELETE')
    </form>
@endsection

@php
    $existingImageUrl = null;
    $existingImageName = null;

    if (!empty($record->filename)) {
        $existingImageName = $record->filename;

        if (($record->source ?? 'file') === 'file' && !empty($record->path)) {
            $existingImageUrl = asset($record->path . '/resized/' . $record->filename);
        } elseif (!empty($record->directory)) {
            $existingImageUrl = rtrim($record->directory, '/') . '/resized/' . $record->filename;
        }
    } elseif (!empty($record->image)) {
        $existingImageName = basename($record->image);
        $existingImageUrl = asset($record->image);
    }
@endphp

@section('page-scripts')
    <script src="{{ asset('assets/libs/ckeditor5/build/ckeditor.js') }}"></script>
    <script>
        ClassicEditor.create(document.querySelector('.editor'), {
            toolbar: [
                'heading', '|',
                'bold', 'italic', 'underline', '|',
                'bulletedList', 'numberedList', 'link', '|',
                'fontColor', 'fontBackgroundColor', '|',
                'undo', 'redo'
            ],
            heading: {
                options: [{
                        model: 'paragraph',
                        title: 'Paragraph',
                        class: 'ck-heading_paragraph'
                    },
                    {
                        model: 'heading1',
                        view: 'h1',
                        title: 'Heading 1',
                        class: 'ck-heading_heading1'
                    },
                    {
                        model: 'heading2',
                        view: 'h2',
                        title: 'Heading 2',
                        class: 'ck-heading_heading2'
                    },
                    {
                        model: 'heading3',
                        view: 'h3',
                        title: 'Heading 3',
                        class: 'ck-heading_heading3'
                    }
                ]
            }
        }).catch(error => console.error(error));
    </script>
    <script>
        (() => {
            const input = document.getElementById('image');
            const dropzone = document.getElementById('image-dropzone');
            const preview = document.getElementById('image-preview');
            const img = document.getElementById('preview-img');
            const nameEl = document.getElementById('preview-name');
            const metaEl = document.getElementById('preview-meta');
            const removeBtn = document.getElementById('remove-image');
            const serverError = document.getElementById('image-server-error');

            const existingImage = @json(
                $existingImageUrl
                    ? [
                        'url' => $existingImageUrl,
                        'name' => $existingImageName ?? 'Current image',
                    ]
                    : null);

            let objectUrl = null;

            const formatSize = bytes =>
                bytes < 1024 * 1024 ?
                (bytes / 1024).toFixed(0) + ' KB' :
                (bytes / (1024 * 1024)).toFixed(2) + ' MB';

            function clearServerError() {
                if (serverError) serverError.remove();
                dropzone.classList.remove('is-invalid');
            }

            function reset() {
                input.value = '';
                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }
                img.onload = null;
                img.removeAttribute('src');
                nameEl.textContent = '';
                metaEl.textContent = '';
                preview.classList.add('d-none');
                dropzone.classList.remove('d-none');
            }

            function showExistingPreview(data) {
                if (!data || !data.url) return reset();

                if (objectUrl) {
                    URL.revokeObjectURL(objectUrl);
                    objectUrl = null;
                }

                img.onload = () => {
                    metaEl.textContent = `${img.naturalWidth} × ${img.naturalHeight} px · Saved image`;
                };
                img.src = data.url;
                nameEl.textContent = data.name;
                metaEl.textContent = 'Saved image';

                dropzone.classList.add('d-none');
                preview.classList.remove('d-none');
            }

            function showPreview(file) {
                if (!file) {
                    return existingImage ? showExistingPreview(existingImage) : reset();
                }

                if (objectUrl) URL.revokeObjectURL(objectUrl);
                objectUrl = URL.createObjectURL(file);

                img.onload = () => {
                    metaEl.textContent =
                        `${img.naturalWidth} × ${img.naturalHeight} px · ${formatSize(file.size)}`;
                };
                img.src = objectUrl;
                nameEl.textContent = file.name;
                metaEl.textContent = formatSize(file.size);

                dropzone.classList.add('d-none');
                preview.classList.remove('d-none');
            }

            if (existingImage) {
                showExistingPreview(existingImage);
            }

            input.addEventListener('change', () => {
                clearServerError();
                if (input.files.length > 0) {
                    showPreview(input.files[0]);
                } else if (existingImage) {
                    showExistingPreview(existingImage);
                } else {
                    reset();
                }
            });

            removeBtn.addEventListener('click', () => {
                clearServerError();
                reset();
            });

            dropzone.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    input.click();
                }
            });

            ['dragenter', 'dragover'].forEach(evt =>
                dropzone.addEventListener(evt, e => {
                    e.preventDefault();
                    dropzone.classList.add('is-dragover');
                }));

            ['dragleave', 'drop'].forEach(evt =>
                dropzone.addEventListener(evt, e => {
                    e.preventDefault();
                    dropzone.classList.remove('is-dragover');
                }));

            dropzone.addEventListener('drop', e => {
                const file = e.dataTransfer.files[0];
                if (!file) return;
                const dt = new DataTransfer();
                dt.items.add(file);
                input.files = dt.files;
                clearServerError();
                showPreview(file);
            });
        })();
    </script>
@endsection
