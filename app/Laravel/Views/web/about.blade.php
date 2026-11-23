@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-5">
            <div class="col-12 col-lg-7">
                <h1 class="headline headline-xl mb-3">About us</h1>

                <div class="prose">
                    <p class="deck">{{ \Illuminate\Support\Str::limit($content, 200) }}</p>

                    <h2>Who we are</h2>
                    <p>{{ $content }}</p>

                    <h2>Our Mission</h2>
                    <p>{{ $content }}</p>

                    <h2>Our Vission</h2>
                    <p>{{ $content }}</p>

                    <h2>What we do</h2>
                    <p>{{ $content }}</p>

                    <h2>Where we're going</h2>
                    <p>{{ $content }}</p>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <figure class="mb-4">
                    <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide mb-0"
                        alt="">
                    <figcaption>Lorem ipsum dolor sit amet consectetur adipisicing elit.</figcaption>
                </figure>
                <figure class="mb-4">
                    <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide mb-0"
                        alt="">
                    <figcaption>Lorem ipsum dolor sit amet consectetur adipisicing elit.</figcaption>
                </figure>
                <figure class="mb-4">
                    <img src="{{ asset('assets/images/article-' . rand(1, 5) . '.jpg') }}" class="story-img wide mb-0"
                        alt="">
                    <figcaption>Lorem ipsum dolor sit amet consectetur adipisicing elit.</figcaption>
                </figure>
            </div>
        </div>

        <hr class="my-5">

        <div class="row">
            <div class="col-12">
                <div class="section-label">Frequently asked questions</div>
                <div class="accordion" id="faq">
                    @for ($i = 1; $i < 8; $i++)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading{{ $i }}">
                                <button class="accordion-button {{ $i != 1 ? 'collapsed' : '' }}" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapse{{ $i }}"
                                    aria-expanded="{{ $i == 1 ? 'true' : 'false' }}"
                                    aria-controls="collapse{{ $i }}">
                                    Lorem ipsum dolor sit, amet consectetur adipisicing elit?
                                </button>
                            </h2>
                            <div id="collapse{{ $i }}"
                                class="accordion-collapse collapse {{ $i == 1 ? 'show' : '' }}"
                                aria-labelledby="heading{{ $i }}" data-bs-parent="#faq">
                                <div class="accordion-body">
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, voluptatum
                                    perspiciatis ducimus nesciunt vel atque aperiam sapiente iure dolor.
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </main>
@endsection
