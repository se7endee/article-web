@extends('portal._layout.main')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="{{ route('portal.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="">Cms</a></li>
            <li class="breadcrumb-item active" aria-current="page">Article</li>
        </ol>
    </nav>
    <div class="page-head">
        <div>
            <h1 class="page-title">Article Page Section</h1>
            <p class="page-date">{{ now()->format('l, j F Y') }}</p>

        </div>
        <a href="{{ route('portal.cms.article.create') }}" class="btn-primary-ink">Create Article</a>
    </div>

    @forelse ($records as $record)
        <div class="page-head">
            <div class="">
                <div class="d-flex gap-3">
                    <a href="{{ route('portal.cms.article.edit', $record->id) }}" class="fw-bold fs-5 text-black">
                        {{ str($record->title)->limit(50) }}
                    </a>
                    <div class="text-muted small"></strong>
                        {{ $record->created_at->format('M j, Y') }} &middot; <i
                            class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong> </div>
                </div>
                <div class="text-muted small">-</div>

                {!! str($record->content)->limit(150) !!}
            </div>
        </div>
    @empty
        No data found
    @endforelse
@endsection
