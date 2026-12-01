@extends('web._layout.main')

@section('content')
    <main>
        <h1 class="headline headline-xl mb-1">Explore Our Articles.</h1>
        <p class="deck mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Recusandae reiciendis aut beatae ad!
            fugiat.</p>

        <hr class="mb-4">

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @forelse ($records as $record)
                <div class="col">
                    <article>
                        <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}" class="story-img"
                            alt="">
                        <a href="{{ request()->route('domain')
                            ? route('domain.articles.show', ['domain' => $record->user->domain, 'id' => $record->id])
                            : route('web.articles.show', $record->id) }}"
                            class="story-link headline headline-md d-block mb-1">
                            {{ $record->title }}
                        </a>
                        <div class="d-flex justify-content-between">
                            <p class="meta">By

                                <a
                                    @if ($record->user->domain) href="{{ route('domain.about', $record->user->domain) }}" @endif>
                                    <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
                                </a>
                                &middot;
                                <i class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                            </p>
                            <p class="meta mx-3">{{ $record->created_at->format('M j, Y') }}</p>
                        </div>

                    </article>
                </div>
            @empty
                <div class="col text-muted"> No data found</div>
            @endforelse
        </div>
    </main>
@endsection
