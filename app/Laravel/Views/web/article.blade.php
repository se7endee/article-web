@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <article>
                    <h1 class="headline headline-xl mb-2">{{ $title }}</h1>

                    <p class="meta pb-3 mb-3 border-bottom">
                        By <strong>Ipsum Dolor</strong> &middot; November {{ rand(1, 30) }}, {{ rand(2020, 2026) }}
                    </p>

                    <figure class="mb-4">
                        <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide mb-0"
                            alt="">
                        <figcaption>{{ $title }}</figcaption>
                    </figure>

                    <div class="content">
                        <p>{{ $content }}</p>
                        <p>{{ $content }} {{ $content }}</p>
                        <p>{{ $content }} {{ $content }}</p>
                        <p>{{ $content }}</p>
                        <p>{{ $content }} {{ $content }}</p>
                        <p>{{ $content }}</p>
                    </div>
                </article>
            </div>

            <aside class="col-12 col-lg-4 side-col">
                <div class="section-label">Trending articles</div>
                <ul class="story-list ranked mb-5">
                    @for ($i = 0; $i < 5; $i++)
                        <li>
                            <div>
                                <a href="{{ route('web.article') }}" class="story-link headline headline-sm d-block">
                                    {{ $title }}
                                </a>
                                <span class="meta">Nov {{ rand(1, 30) }}, {{ rand(2020, 2026) }}</span>
                            </div>
                        </li>
                    @endfor
                </ul>

                <div class="section-label">Featured articles</div>
                <ul class="story-list mb-3">
                    @for ($i = 0; $i < 2; $i++)
                        <li>
                            <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}" class="story-img"
                                alt="">
                            <a href="{{ route('web.article') }}" class="story-link headline headline-sm d-block">
                                {{ $title }}
                            </a>
                            <span class="meta">By Ipsum Dolor</span>
                        </li>
                    @endfor
                </ul>
                <a class="meta story-link" href="{{ route('web.featured') }}">More featured articles &rarr;</a>
            </aside>
        </div>
    </main>
@endsection
