@extends('portal._layout.main')

@section('content')
    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to update this section?');">
        @csrf
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('portal.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="">Cms</a></li>
                <li class="breadcrumb-item"><a href="{{ route('portal.cms.contact') }}">Contact Us</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>
        <div class="page-head">
            <div>
                <h1 class="page-title">Contact us Page Section</h1>
                <p class="page-date">{{ now()->format('l, j F Y') }}</p>

            </div>
            <div class="">
                <button type="submit" class="btn-primary-ink">Update Section</button>
                <button type="submit" form="delete-section-form" class="btn-primary-ink-danger">Delete Section</button>
            </div>
        </div>

        <div class="form-row-in">
            <label for="title" class="form-label-ink fs-6  mb-2 mx-1">Section Title:</label>
            <div class="form-field">
                <input name="title" type="text" id="title" class="form-control field-control"
                    value="{{ old('title', $record->title) }}" required>
            </div>
        </div>

        <br>
        <label class="form-label-ink fs-6 mb-2 mx-1 p-0">Section Content:</label>
        <div id="editor">
            <textarea class="form-control editor" name="content">{!! old('content', $record->content) !!}</textarea>
        </div>
    </form>
    <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete this?');"
        id="delete-section-form">
        @csrf
        @method('DELETE')
    </form>
@endsection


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
@endsection
