@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-5">

            <div class="col-12 col-lg-4">
                @if (request()->route('domain'))
                    <h1 class="headline headline-xl mb-3">
                        {{ $contact_us->title ?? $title_placeholder }}
                    </h1>
                    <p class="deck">{!! $contact_us->content ?? $placeholder !!}</p>
                    @forelse ($records['contact'] as $record)
                        <p class="meta mt-4"><strong>{{ $record->title }}</strong></p>
                        <p>{!! $record->content !!}</p>
                    @empty
                    @endforelse
                    <p class="meta mt-4"><strong>Email Address</strong></p>
                    <p>{{ $user }}</p>
                @else
                    <h1 class="headline headline-xl mb-3">Contact us</h1>
                    <p class="deck mb-4">Have a tip, a correction or a question? Write to us and we'll get back to you.</p>

                    <p class="meta mb-1"><strong>Email Address</strong></p>
                    <p class="mb-3">{{ config('mail.from.address') }}</p>

                    <p class="meta mb-1"><strong>Address</strong></p>
                    <p>123 Lorem Street<br>Ipsum City</p>
                @endif
            </div>

            <div class="col-12 col-lg-8">

                @if (session()->has('notification-status'))
                    <div class="alert alert-{{ in_array(session()->get('notification-status'), ['failed', 'error', 'danger']) ? 'danger' : session()->get('notification-status') }}"
                        role="alert">
                        {{ session()->get('notification-msg') }}
                    </div>
                @endif
                <form class="contact-form row g-3" method="POST" action="">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                            id="name" value="{{ old('name') }}">
                        @error('name')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" value="{{ old('email') }}">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="topic" class="form-label">Topic</label>
                        <select id="topic" name="topic" class="form-select @error('topic') is-invalid @enderror"
                            value="{{ old('topic') }}">
                            <option value="">Choose...</option>
                            <option>News tip</option>
                            <option>Correction</option>
                            <option>General</option>
                        </select>
                        @error('topic')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control @error('message') is-invalid @enderror" id="message" rows="6" name="message"
                            value="{{ old('message') }}"></textarea>
                        @error('message')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-12 d-grid">
                        <button type="submit" class="btn-ink">Send message</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
