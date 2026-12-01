@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <article>
                    <h1 class="headline headline-xl mb-2">{{ $record->title ?? $title_test }}</h1>

                    <p class="meta pb-3 mb-3 border-bottom">
                        By
                        <a
                            @if ($record->user->domain) href="{{ route('domain.about', $record->user->domain) }}" @endif>
                            <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
                        </a>
                        &middot;
                        {{ $record->created_at->format('M j, Y') }} &middot; <i
                            class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                    </p>

                    <figure class="mb-4">
                        <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide mb-0"
                            alt="">
                        <figcaption>{{ $record->title ?? $title_test }}</figcaption>
                    </figure>

                    <div class="content">
                        {!! $record->content !!}
                    </div>
                </article>
            </div>

            <aside class="col-12 col-lg-4 side-col">
                <div class="section-label">Trending articles</div>
                <ul class="story-list ranked mb-5">
                    @forelse ($trending as $record)
                        <li>
                            <div>
                                <a href="{{ request()->route('domain')
                                    ? route('domain.articles.show', ['domain' => $record->user->domain, 'id' => $record->id])
                                    : route('web.articles.show', $record->id) }}"
                                    class="story-link headline headline-sm d-block">
                                    {{ $record->title ?? $title_test }}
                                </a>
                                <p class="meta">By
                                    <a
                                        @if ($record->user->domain) href="{{ route('domain.about', $record->user->domain) }}" @endif>
                                        <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
                                    </a>
                                    &middot; {{ $record->created_at->format('M j, Y') }} &middot; <i
                                        class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                                </p>
                            </div>
                        </li>
                    @empty
                    @endforelse
                </ul>

                <div class="section-label">Featured articles</div>
                <ul class="story-list mb-3">
                    @forelse ($featured as $record)
                        <li>
                            <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}" class="story-img"
                                alt="">
                            <a href="{{ request()->route('domain')
                                ? route('domain.articles.show', ['domain' => $record->user->domain, 'id' => $record->id])
                                : route('web.articles.show', $record->id) }}"
                                class="story-link headline headline-sm d-block">
                                {{ $record->title ?? $title_test }}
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
                        </li>
                    @empty
                    @endforelse
                </ul>
                <a class="meta story-link"
                    href="{{ request()->route('domain') ? route('domain.articles', $record->user->domain) : route('web.articles') }}">More
                    featured articles &rarr;</a>
            </aside>
        </div>
    </main>
@endsection
