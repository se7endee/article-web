@extends('portal._layout.main')

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-3">
            <li class="breadcrumb-item"><a href="{{ route('portal.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="">Cms</a></li>
            <li class="breadcrumb-item active" aria-current="page">Frequently Asked Question</li>
        </ol>
    </nav>
    <div class="page-head">
        <div>
            <h1 class="page-title">Frequently Asked Question Section</h1>
            <p class="page-date">{{ now()->format('l, j F Y') }}</p>

        </div>
        <a href="{{ route('portal.cms.faq.create') }}" class="btn-primary-ink">Add FAQ</a>
    </div>

    @forelse ($records as $record)
        <div class="page-head">
            <div class="">
                <a href="{{ route('portal.cms.faq.edit', $record->id) }}" class="fw-bold fs-5 text-black">
                    {{ $record->title }}
                </a>
                {!! $record->content !!}
            </div>
        </div>
    @empty
        No data found
    @endforelse
@endsection
