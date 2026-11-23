<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page_title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Source+Serif+4:ital,opsz,wght@0,8..60,500;0,8..60,600;1,8..60,400&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Anton&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        :root {
            --paper: #faf8f4;
            --ink: #1c1b19;
            --ink-soft: #5f5c55;
            --rule: #dcd7cc;
            --accent: #9b2f1d;
            --accent-dark: #7b2314;
            --panel: #20251f;
            --serif: "Source Serif 4", Georgia, "Times New Roman", serif;
            --sans: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            font-family: var(--sans);
            font-size: 15px;
            -webkit-font-smoothing: antialiased;
        }

        a,
        .link-btn {
            color: var(--accent);
            text-underline-offset: 3px;
        }

        a:hover,
        .link-btn:hover {
            color: var(--accent-dark);
        }

        .link-btn {
            background: none;
            border: 0;
            padding: 0;
            font: inherit;
            text-decoration: underline;
            cursor: pointer;
        }

        .auth-side {
            padding: 2.5rem 1.5rem;
        }

        .auth-inner {
            width: 100%;
            max-width: 380px;
        }

        .brand {
            font-family: "Anton";
            font-weight: 400;
            font-size: 1.25rem;
            letter-spacing: -0.01em;
            color: var(--ink);
            text-decoration: none;
        }

        .brand:hover {
            color: var(--ink);
        }

        .brand-rule {
            border: 0;
            border-top: 2px solid var(--ink);
            margin: 0.75rem 0 3rem;
            opacity: 1;
        }

        .auth-title {
            font-family: var(--serif);
            font-weight: 600;
            font-size: clamp(1.9rem, 4vw, 2.4rem);
            line-height: 1.15;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
        }

        .auth-sub {
            color: var(--ink-soft);
            margin-bottom: 2rem;
        }

        .field-label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--ink);
            margin-bottom: 0.35rem;
        }

        .field-control {
            border: 1px solid #c9c3b6;
            border-radius: 3px;
            background: #fff;
            padding: 0.65rem 0.8rem;
            font-size: 0.95rem;
            color: var(--ink);
        }

        .field-control:focus {
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(28, 27, 25, 0.1);
            background: #fff;
        }

        .form-check-input {
            border-color: #9a9588;
            border-radius: 2px;
        }

        .form-check-input:checked {
            background-color: var(--ink);
            border-color: var(--ink);
        }

        .form-check-input:focus {
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(28, 27, 25, 0.1);
        }

        .check-label {
            font-size: 0.85rem;
            color: var(--ink-soft);
        }

        .btn-submit {
            background: var(--ink);
            color: #fff;
            border: 0;
            border-radius: 3px;
            padding: 0.7rem 1rem;
            font-weight: 500;
            letter-spacing: 0.01em;
            transition: background 0.15s ease;
        }

        .btn-submit:hover,
        .btn-submit:focus {
            background: var(--accent);
            color: #fff;
        }

        .auth-foot {
            margin-top: 2rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--rule);
            color: var(--ink-soft);
            font-size: 0.875rem;
        }

        .alert {
            border-radius: 3px;
            font-size: 0.875rem;
            padding: 0.7rem 0.9rem;
        }

        .editorial {
            background: var(--panel);
            color: #e9e5db;
            padding: 3rem 4rem;
        }

        .editorial-kicker {
            font-size: 0.72rem;
            font-weight: 500;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #a9a597;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid rgba(233, 229, 219, 0.2);
        }

        .editorial-quote {
            font-family: var(--serif);
            font-size: clamp(1.5rem, 2.2vw, 2rem);
            line-height: 1.35;
            font-weight: 500;
            letter-spacing: -0.01em;
            max-width: 30ch;
            margin: 0;
        }

        .editorial-cite {
            margin-top: 1.25rem;
            font-size: 0.85rem;
            color: #a9a597;
        }

        .editorial-foot {
            font-size: 0.78rem;
            color: #8d897c;
        }

        .modal-content {
            border: 0;
            border-radius: 3px;
            background: var(--paper);
        }

        .modal-header {
            border-bottom: 1px solid var(--rule);
            padding: 1.25rem 1.5rem;
        }

        .modal-title {
            font-family: var(--serif);
            font-weight: 600;
            font-size: 1.35rem;
            letter-spacing: -0.01em;
        }

        .modal-body {
            padding: 1.5rem;
            color: var(--ink-soft);
            font-size: 0.9rem;
            line-height: 1.65;
        }

        .modal-body h3 {
            font-family: var(--serif);
            font-size: 1rem;
            font-weight: 600;
            color: var(--ink);
            margin: 1.5rem 0 0.35rem;
        }

        .modal-body h3:first-child {
            margin-top: 0;
        }

        .modal-footer {
            border-top: 1px solid var(--rule);
        }

        .btn-close-terms {
            background: transparent;
            border: 1px solid #c9c3b6;
            border-radius: 3px;
            color: var(--ink);
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .btn-close-terms:hover {
            border-color: var(--ink);
        }

        @media (max-width: 991.98px) {
            .brand-rule {
                margin-bottom: 2rem;
            }
        }
    </style>
</head>

<body>
    <main class="container-fluid p-0">
        <div class="row g-0 min-vh-100">

            <aside class="col-lg-6 d-none d-lg-flex flex-column justify-content-between editorial">
                <figure class="mb-0">
                    <blockquote class="editorial-quote">
                        Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptatem totam delectus ipsam
                        rem consectetur facere quis quidem tenetur.
                    </blockquote>
                    <figcaption class="editorial-cite">Ipsum Dolor</figcaption>
                </figure>

                <div class="editorial-foot">&copy; 2026 {{ config('app.name') }}. All rights reserved.</div>
            </aside>

            <section class="col-lg-6 d-flex align-items-center justify-content-center auth-side">
                <div class="auth-inner">
                    <p class="brand">Lorem Ipsum</p>
                    <hr class="brand-rule">

                    <h1 class="auth-title">Create your account</h1>
                    <p class="auth-sub">Register to start creating articles.</p>

                    @session('notification-msg')
                        <div class="alert alert-{{ session('notification-status') }}" role="alert">
                            {{ $value }}
                        </div>
                    @endsession

                    <form method="POST" action="{{ route('portal.auth.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="field-label @error('email') text-danger @enderror">Email
                                address</label>
                            <input name="email" type="email"
                                class="form-control field-control @error('email') is-invalid @enderror" id="email"
                                autocomplete="email" autofocus required>
                            @error('email')
                                <div class="small text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="first_name" class="field-label @error('first_name') text-danger @enderror">First
                                Name</label>
                            <input name="first_name" type="text" class="form-control field-control" id="first_name"
                                autocomplete="first_name" required>
                            @error('first_name')
                                <div class="small text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="last_name" class="field-label @error('last_name') text-danger @enderror">Last
                                Name</label>
                            <input name="last_name" type="text" class="form-control field-control" id="last_name"
                                autocomplete="last_name" required>
                            @error('last_name')
                                <div class="small text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password"
                                class="field-label @error('password') text-danger @enderror">Password</label>
                            <input name="password" type="password"
                                class="form-control field-control @error('password') is-invalid @enderror"
                                id="password" required>
                            @error('password')
                                <div class="small text-danger">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="password_confirmation"
                                class="field-label @error('password') text-danger @enderror">Confirm Password</label>
                            <input name="password_confirmation" type="password"
                                class="form-control field-control @error('password') is-invalid @enderror"
                                id="password_confirmation" required>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                            <label class="form-check-label check-label" for="agreeTerms">
                                I have read and agree to the
                                <button type="button" class="link-btn" data-bs-toggle="modal"
                                    data-bs-target="#termsAndCondition">Terms and Conditions</button>.
                            </label>
                        </div>

                        <button class="btn btn-submit w-100" type="submit">Create account</button>
                    </form>

                    <p class="auth-foot mb-0">
                        Already have an account? <a href="{{ route('portal.auth.login') }}">Log in here.</a>
                    </p>
                </div>
            </section>

        </div>

        <div class="modal fade" id="termsAndCondition" tabindex="-1" aria-labelledby="termsTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title" id="termsTitle">Terms and Conditions</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h3>1. Lorem Ipsum</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi distinctio incidunt non.
                        </p>

                        <h3>2. Lorem Ipsum</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi distinctio incidunt non.
                        </p>

                        <h3>3. Lorem Ipsum</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi distinctio incidunt non.
                        </p>

                        <h3>4. Lorem Ipsum</h3>
                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Excepturi distinctio incidunt non.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-close-terms" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
