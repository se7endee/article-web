@extends('web._layout.main')

@section('content')
    <main>
        <h1 class="headline headline-xl mb-1">Explore Our Articles.</h1>
        <p class="deck mb-0">Lorem ipsum dolor sit amet consectetur adipisicing elit. Recusandae reiciendis aut beatae ad!
            fugiat.</p>

        <hr class="mb-4">

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @for ($i = 0; $i < 15; $i++)
                <div class="col">
                    <article>
                        <img src="{{ asset('assets/images/article-' . rand(6, 10) . '.jpg') }}" class="story-img"
                            alt="">
                        <a href="{{ route('web.article') }}" class="story-link headline headline-md d-block mb-1">
                            {{ $title }}
                        </a>
                        <div class="d-flex justify-content-between">
                            <p class="meta">By <strong>Ipsum Dolor</strong></p>
                            <p class="meta mx-3">Nov {{ rand(1, 30) }}, {{ rand(2020, 2026) }}</p>
                        </div>

                    </article>
                </div>
            @endfor
        </div>
    </main>
@endsection
