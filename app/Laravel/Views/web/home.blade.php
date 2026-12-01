@extends('web._layout.main')

@section('content')
    <main>

        @if (!$trending)
            <div class="col text-muted"> No data found</div>
        @else
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <article>
                        <a href="{{ request()->route('domain')
                            ? route('domain.articles.show', ['domain' => $trending->user->domain, 'id' => $trending->id])
                            : route('web.articles.show', $trending->id) }}"
                            class="story-link">
                            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide"
                                alt="">
                            <h1 class="headline headline-xl mb-2">{{ $trending->title }}</h1>
                        </a>
                        <p class="meta">By
                            <a
                                @if ($trending->user->domain) href="{{ route('domain.about', $trending->user->domain) }}" @endif>
                                <strong>{{ $trending->user->first_name }} {{ $trending->user->last_name }}</strong>
                            </a>
                            &middot; {{ $trending->created_at->format('M j, Y') }}
                            &middot; <i class="bi bi-eye-fill mx-1"></i><strong>{{ $trending->view }}</strong>
                        </p>
                    </article>
                </div>

                <div class="col-12 col-lg-4 side-col">
                    <div class="section-label">Latest</div>
                    <ul class="story-list">
                        @forelse ($latest as $record)
                            <li>
                                <a href="{{ request()->route('domain')
                                    ? route('domain.articles.show', ['domain' => $record->user->domain, 'id' => $record->id])
                                    : route('web.articles.show', $record->id) }}"
                                    class="story-link headline headline-sm d-block">
                                    {{ $record->title }}
                                </a>
                                <p class="meta">By
                                    <a
                                        @if ($record->user->domain) href="{{ route('domain.about', $record->user->domain) }}" @endif>
                                        <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
                                    </a>
                                    &middot;
                                    {{ $record->created_at->format('M j, Y') }} &middot; <i
                                        class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                                </p>
                            </li>
                        @empty
                            <div class="col text-muted">You currently do not have enough article</div>
                        @endforelse
                    </ul>
                </div>
            </div>

            <hr class="my-4">

            <div class="section-label">Top stories</div>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @forelse ($trendings as $record)
                    <div class="col">
                        <article>
                            <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img"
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
                                    &middot; <i class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                                </p>
                                <p class="meta mx-3">{{ $record->created_at->format('M j, Y') }}</p>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col text-muted">You currently do not have enough article</div>
                @endforelse
            </div>

            <hr class="my-5">

            <div class="section-label">More to read</div>
            <div class="row g-5">
                @forelse ($more as $record)
                    <div class="col-12 col-lg-6">
                        <ul class="story-list">
                            @for ($i = 0; $i < 1; $i++)
                                <li class="d-flex gap-3">
                                    <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}"
                                        class="story-img thumb" alt="">
                                    <div>
                                        <a href="{{ request()->route('domain')
                                            ? route('domain.articles.show', ['domain' => $record->user->domain, 'id' => $record->id])
                                            : route('web.articles.show', $record->id) }}"
                                            class="story-link headline headline-sm d-block">
                                            {{ $record->title }}
                                        </a>
                                        <p class="meta">By
                                            <a
                                                @if ($record->user->domain) href="{{ route('domain.about', $record->user->domain) }}" @endif>
                                                <strong>{{ $record->user->first_name }}
                                                    {{ $record->user->last_name }}</strong>
                                            </a>
                                            &middot;
                                            {{ $record->created_at->format('M j, Y') }} &middot; <i
                                                class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                                        </p>
                                    </div>
                                </li>
                            @endfor
                        </ul>
                    </div>
                @empty
                    <div class="col text-muted">You currently do not have enough article</div>
                @endforelse
            </div>
        @endif

    </main>
@endsection
