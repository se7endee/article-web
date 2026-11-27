@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-5">
            <div class="col-12 col-lg-7">

                @auth('web')
                    <h1 class="headline headline-xl mb-1">
                        {{ $about_us->title ?? 'This text is placeholder, Please fill the corresponding page field' }}
                    </h1>
                    <div class="prose">
                        <p class="deck">{!! $about_us->content ?? $placeholder !!}</p>

                        @forelse ($records['about'] as $record)
                            <h2 class="mt-5">{{ $record->title }}</h2>
                            <p class="deck">{!! $record->content !!}</p>
                        @empty
                            <h2 class="mt-5">No Data Found</h2>
                        @endforelse
                    </div>
                @else
                    <h1 class="headline headline-xl mb-1">About Us</h1>
                    <div class="prose">
                        <p class="deck">{{ $placeholder }}</p>

                        <h2 class="mt-5">Who we are</h2>
                        <p class="deck">{{ $placeholder }}</p>

                        <h2 class="mt-5">Our Mission</h2>
                        <p class="deck">{{ $placeholder }}</p>

                        <h2 class="mt-5">Our Vission</h2>
                        <p class="deck">{{ $placeholder }}</p>

                        <h2 class="mt-5">What we do</h2>
                        <p class="deck">{{ $placeholder }}</p>

                        <h2 class="mt-5">Where we're going</h2>
                        <p class="deck">{{ $placeholder }}</p>
                    </div>
                @endauth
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
                <div class="section-label fs-5">Frequently asked questions</div>


                @auth('web')
                    @forelse ($records['faq'] as $record)
                        <div class="accordion" id="faq">
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading{{ $loop->iteration }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapse{{ $loop->iteration }}"
                                        aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                        aria-controls="collapse{{ $loop->iteration }}">
                                        {{ $record->title }}
                                    </button>
                                </h2>
                                <div id="collapse{{ $loop->iteration }}"
                                    class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                    aria-labelledby="heading{{ $loop->iteration }}" data-bs-parent="#faq">
                                    <div class="accordion-body">
                                        {!! $record->content !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        @for ($i = 1; $i < 3; $i++)
                            <div class="accordion" id="faq">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading{{ $i }}">
                                        <button class="accordion-button {{ $i != 1 ? 'collapsed' : '' }}" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse{{ $i }}"
                                            aria-expanded="{{ $i == 1 ? 'true' : 'false' }}"
                                            aria-controls="collapse{{ $i }}">
                                            This text is placeholder, Please fill the corresponding page field
                                        </button>
                                    </h2>
                                    <div id="collapse{{ $i }}"
                                        class="accordion-collapse collapse {{ $i == 1 ? 'show' : '' }}"
                                        aria-labelledby="heading{{ $i }}" data-bs-parent="#faq">
                                        <div class="accordion-body">
                                            {{ $placeholder }}
                                        </div>
                                    </div>
                                </div>
                        @endfor
                    @endforelse
                @else
                    @for ($i = 1; $i < 4; $i++)
                        <div class="accordion" id="faq">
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
                @endauth

            </div>
        </div>
        </div>
    </main>
@endsection


{{-- @auth('web')
                    @else
                    @endauth --}}
