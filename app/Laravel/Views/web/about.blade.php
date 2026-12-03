@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-5">
            <div class="col-12 col-lg-7">

                @if ($records->isNotEmpty())
                    @php $first = $records->first(); @endphp

                    <h1 class="headline headline-xl mb-1">{{ $first->title }}</h1>

                    <div class="prose">
                        <p class="deck">{{ $first->content }}</p>

                        @foreach ($records->skip(1) as $record)
                            <h2 class="mt-5">{{ $record->title }}</h2>
                            <p class="deck">{{ $record->content }}</p>
                        @endforeach
                    </div>
                @else
                    <h1 class="headline headline-xl mb-1">No Data Found</h1>
                @endif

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

                @forelse ($faq as $record)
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
                    <h1 class="headline headline-xl mb-1">No Data Found</h1>
                @endforelse

            </div>
        </div>
    </main>
@endsection
