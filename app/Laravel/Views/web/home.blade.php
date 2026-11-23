@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <article>
                    <a href="{{ route('web.article') }}" class="story-link">
                        <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide"
                            alt="">
                        <h1 class="headline headline-xl mb-2">{{ $title }}</h1>
                    </a>
                    <p class="meta">By <strong>Ipsum Dolor</strong> &middot; Nov {{ rand(1, 30) }},
                        {{ rand(2020, 2026) }}
                    </p>
                </article>
            </div>

            <div class="col-12 col-lg-4 side-col">
                <div class="section-label">Latest</div>
                <ul class="story-list">
                    @for ($i = 0; $i < 5; $i++)
                        <li>
                            <a href="{{ route('web.article') }}" class="story-link headline headline-sm d-block">
                                {{ $title }}
                            </a>
                            <span class="meta">Nov {{ rand(1, 30) }}, {{ rand(2020, 2026) }}</span>
                        </li>
                    @endfor
                </ul>
            </div>
        </div>

        <hr class="my-4">

        <div class="section-label">Top stories</div>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @for ($i = 0; $i < 6; $i++)
                <div class="col">
                    <article>
                        <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img"
                            alt="">
                        <a href="{{ route('web.article') }}" class="story-link headline headline-md d-block mb-1">
                            {{ $title }}
                        </a>
                        <p class="meta">By <strong>Ipsum Dolor</strong> &middot; Nov {{ rand(1, 30) }},
                            {{ rand(2020, 2026) }}</p>
                    </article>
                </div>
            @endfor
        </div>

        <hr class="my-5">

        <div class="section-label">More to read</div>
        <div class="row g-5">
            @for ($col = 0; $col < 2; $col++)
                <div class="col-12 col-lg-6">
                    <ul class="story-list">
                        @for ($i = 0; $i < 3; $i++)
                            <li class="d-flex gap-3">
                                <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}"
                                    class="story-img thumb" alt="">
                                <div>
                                    <a href="{{ route('web.article') }}" class="story-link headline headline-sm d-block">
                                        {{ $title }}
                                    </a>
                                    <span class="meta">Nov {{ rand(1, 30) }}, {{ rand(2020, 2026) }}</span>
                                </div>
                            </li>
                        @endfor
                    </ul>
                </div>
            @endfor
        </div>
    </main>
@endsection
