@extends('web._layout.main')

@section('content')
    <main>

        @if (!$trending)
            <div class="col text-muted"> No data found</div>
        @else
            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <article>
                        <a href="{{ route('web.articles.show', $trending->id) }}" class="story-link">
                            <img src="{{ $trending->image_url }}" class="story-img wide" alt="">
                            <h1 class="headline headline-xl mb-2">{{ $trending->title }}</h1>
                        </a>
                        <p class="meta">By
                            <strong>{{ $trending->user->first_name }} {{ $trending->user->last_name }}</strong>
                            &middot; {{ $trending->created_at->format('M j, Y') }}
                            &middot; <i class="bi bi-eye-fill mx-1"></i><strong>{{ $trending->view }}</strong>
                        </p>
                    </article>
                </div>

                <div class="col-12 col-lg-4 side-col">
                    <div class="section-label">Featured Articles</div>
                    <ul class="story-list">
                        @forelse ($featured as $record)
                            <li>
                                <a href="{{ route('web.articles.show', $record->id) }}"
                                    class="story-link headline headline-sm d-block">
                                    {{ $record->title }}
                                </a>
                                <p class="meta">By
                                    <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
                                    &middot;
                                    {{ $record->created_at->format('M j, Y') }} &middot; <i
                                        class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                                </p>
                            </li>
                        @empty
                            <div class="col text-muted">You currently do not have featured article</div>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endif

        @foreach ($sections as $section)
            <hr class="my-5">

            @switch($section->id)
                @case(2)
                    <div class="section-label">{{ $section->title }}</div>
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                        @forelse ($trendings as $record)
                            <div class="col">
                                <article>
                                    <img src="{{ $record->image_url }}" class="story-img" alt="">
                                    <a href="{{ route('web.articles.show', $record->id) }}"
                                        class="story-link headline headline-md d-block mb-1">
                                        {{ $record->title }}
                                    </a>
                                    <div class="d-flex justify-content-between">
                                        <p class="meta">By
                                            <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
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
                @break

                @case(3)
                    <section class="stats">
                        <div class="stats-grid">
                            <div class="stat">
                                <div class="stat-number text-muted">1.2M</div>
                                <div class="stat-label text-muted">Monthly readers</div>
                            </div>
                            <div class="stat">
                                <div class="stat-number text-muted">340</div>
                                <div class="stat-label text-muted">Articles this year</div>
                            </div>
                            <div class="stat">
                                <div class="stat-number text-muted">58</div>
                                <div class="stat-label text-muted">Contributors</div>
                            </div>
                        </div>
                    </section>
                @break

                @case(4)
                    <div class="section-label">{{ $section->title }}</div>
                    <div class="row g-5">
                        @forelse ($latest as $record)
                            <div class="col-12 col-lg-6">
                                <ul class="story-list">
                                    <li class="d-flex gap-3">
                                        <img src="{{ $record->image_url }}" class="story-img thumb" alt="">
                                        <div>
                                            <a href="{{ route('web.articles.show', $record->id) }}"
                                                class="story-link headline headline-sm d-block">
                                                {{ $record->title }}
                                            </a>
                                            <p class="meta">By
                                                <strong>{{ $record->user->first_name }} {{ $record->user->last_name }}</strong>
                                                &middot; {{ $record->created_at->format('M j, Y') }}
                                                &middot; <i class="bi bi-eye-fill mx-1"></i><strong>{{ $record->view }}</strong>
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        @empty
                            <div class="col text-muted">You currently do not have enough article</div>
                        @endforelse
                    </div>
                @break

                @case(5)
                    <div class="section-label">{{ $section->title ?: $title_placeholder }}</div>
                    <form method="POST" action="" class="row g-2">
                        @csrf
                        <div class="col-12 col-md-8">
                            <input type="email" name="email" class="form-control" placeholder="Your email address">
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-dark w-100">Subscribe</button>
                        </div>
                    </form>
                @break
            @endswitch
        @endforeach

    </main>
@endsection
