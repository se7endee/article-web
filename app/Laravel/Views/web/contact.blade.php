@extends('web._layout.main')

@section('content')
    <main>
        <div class="row g-5">
            <div class="col-12 col-lg-4">
                <h1 class="headline headline-xl mb-3">Contact us</h1>
                <p class="deck mb-4">Have a tip, a correction or a question? Write to us and we'll get back to you.</p>

                <p class="meta mb-1"><strong>Newsroom</strong></p>
                <p class="mb-3">news@example.com</p>

                <p class="meta mb-1"><strong>Address</strong></p>
                <p>123 Lorem Street<br>Ipsum City</p>
            </div>

            <div class="col-12 col-lg-8">
                <form class="contact-form row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email">
                    </div>
                    <div class="col-12">
                        <label for="topic" class="form-label">Topic</label>
                        <select id="topic" class="form-select">
                            <option selected>Choose...</option>
                            <option>News tip</option>
                            <option>Correction</option>
                            <option>General</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label for="message" class="form-label">Message</label>
                        <textarea class="form-control" id="message" rows="6"></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn-ink">Send message</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
@endsection
