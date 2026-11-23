<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page_title }}</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
        :root {
            --ink: #0f2a28;
            --ink-muted: #5b7370;
        }

        body {
            background: #eef3f2;
            color: var(--ink);
        }

        .register-wrap {
            width: 100%;
            max-width: 480px;
        }

        .detail-card {
            border: 1px solid #d3dfdd;
            border-radius: .6rem;
            box-shadow: 0 1px 2px rgba(15, 42, 40, .06);
            overflow: hidden;
            background: #fff;
        }

        .min-w-0 {
            min-width: 0;
        }

        .summary {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #d3dfdd;
        }

        .avatar {
            width: 56px;
            height: 56px;
            flex: 0 0 56px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #0f3d3a;
            color: #fff;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .summary-name {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--ink);
        }

        .summary-email {
            color: var(--ink-muted);
            font-size: .92rem;
        }

        .form-body {
            padding: 1.25rem 1.5rem;
        }

        .field+.field {
            margin-top: 1.1rem;
        }

        .field label {
            display: block;
            margin-bottom: .35rem;
            color: #3e5653;
            font-size: .88rem;
            font-weight: 600;
        }

        .field .form-control {
            border-color: #c5d4d1;
            border-radius: .4rem;
        }

        .field .form-control:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 .2rem rgba(20, 184, 166, .2);
        }

        .field .form-control.is-invalid {
            border-color: #dc2626;
            background-image: none;
        }

        .field .form-control.is-invalid:focus {
            box-shadow: 0 0 0 .2rem rgba(220, 38, 38, .15);
        }

        .pass-wrap {
            position: relative;
        }

        .pass-wrap .form-control {
            padding-right: 2.8rem;
        }

        .toggle-pass {
            position: absolute;
            top: 50%;
            right: .35rem;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--ink-muted);
        }

        .toggle-pass:hover,
        .toggle-pass:focus-visible {
            background: #e3eeec;
            color: var(--ink);
            outline: 0;
        }

        .field-error {
            margin-top: .35rem;
            color: #dc2626;
            font-size: .85rem;
            font-weight: 600;
        }

        .notice {
            margin-bottom: 1.1rem;
            padding: .65rem .85rem;
            border-radius: .4rem;
            font-size: .9rem;
        }

        .terms {
            margin-top: 1.25rem;
            font-size: .88rem;
            color: #3e5653;
        }

        .terms .form-check-input {
            border-color: #c5d4d1;
        }

        .terms .form-check-input:checked {
            background-color: #0f766e;
            border-color: #0f766e;
        }

        .terms .form-check-input:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 .2rem rgba(20, 184, 166, .2);
        }

        .link-brand {
            padding: 0;
            border: 0;
            background: none;
            color: #0f766e;
            font-size: inherit;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 2px;
            vertical-align: baseline;
        }

        .link-brand:hover,
        .link-brand:focus-visible {
            color: #115e59;
        }

        .form-footer {
            padding: 1rem 1.5rem;
            background: #f3f7f6;
            border-top: 1px solid #d3dfdd;
        }

        .btn-brand {
            background: #0f766e;
            border-color: #0f766e;
            color: #fff;
            font-weight: 600;
        }

        .btn-brand:hover,
        .btn-brand:focus-visible {
            background: #115e59;
            border-color: #115e59;
            color: #fff;
        }

        .btn-brand:focus-visible {
            box-shadow: 0 0 0 .2rem rgba(20, 184, 166, .3);
        }

        .btn-brand:disabled {
            background: #0f766e;
            border-color: #0f766e;
            color: #fff;
            opacity: .75;
        }

        .login-line {
            margin-top: 1.1rem;
            text-align: center;
            font-size: .9rem;
            color: var(--ink-muted);
        }

        .login-line a {
            color: #0f766e;
            font-weight: 600;
        }

        .login-line a:hover {
            color: #115e59;
        }

        .terms-modal .modal-content {
            border: 1px solid #d3dfdd;
            border-radius: .6rem;
            overflow: hidden;
        }

        .terms-modal .modal-header,
        .terms-modal .modal-footer {
            background: #f3f7f6;
            border-color: #d3dfdd;
        }

        .terms-modal .modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--ink);
        }

        .terms-modal .modal-body {
            color: #3e5653;
            font-size: .92rem;
        }

        @media (max-width: 575.98px) {
            .summary {
                padding: 1rem;
            }

            .avatar {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                font-size: 1.2rem;
            }

            .form-body,
            .form-footer {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
</head>

<body class="min-vh-100 d-flex align-items-center justify-content-center p-3">
    <main class="register-wrap my-3">

        <div class="card detail-card">

            <div class="summary">
                <span class="avatar" aria-hidden="true"><i class="bi bi-person-plus"></i></span>
                <div class="min-w-0">
                    <h1 class="summary-name">Register Admin Account</h1>
                    <div class="summary-email">Fill in the fields below to start the registration.</div>
                </div>
            </div>

            <form method="POST" action="{{ route('backoffice.auth.store') }}">
                @csrf

                <div class="form-body">

                    @session('notification-msg')
                        <div class="notice alert alert-{{ session('notification-status') }} mb-3" role="alert">
                            {{ $value }}
                        </div>
                    @endsession

                    <div class="field">
                        <label for="registerEmail">Email Address</label>
                        <input name="email" type="email" id="registerEmail"
                            class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}"
                            autofocus required>
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="registerUsername">Username</label>
                        <input name="username" type="text" id="registerUsername"
                            class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}"
                            required>
                        @error('username')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="registerPassword">Password</label>
                        <div class="pass-wrap">
                            <input name="password" type="password" id="registerPassword"
                                class="form-control @error('password') is-invalid @enderror">
                            <button type="button" class="toggle-pass"
                                onclick="togglePassword('registerPassword', this)"
                                aria-label="Toggle password visibility">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="registerPasswordConfirm">Confirm Password</label>
                        <div class="pass-wrap">
                            <input name="password_confirmation" type="password" id="registerPasswordConfirm"
                                class="form-control @error('password') is-invalid @enderror">
                            <button type="button" class="toggle-pass"
                                onclick="togglePassword('registerPasswordConfirm', this)"
                                aria-label="Toggle confirm password visibility">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-check terms">
                        <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                        <label class="form-check-label" for="agreeTerms">
                            I have read and agree to the
                            <button type="button" class="link-brand" data-bs-toggle="modal"
                                data-bs-target="#termsAndCondition">Terms and Conditions</button>.
                        </label>
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-brand w-100">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"
                            aria-hidden="true"></span>
                        <span class="btn-text">Register Account</span>
                    </button>
                </div>
            </form>
        </div>

        <p class="login-line">Already have an account? <a href="{{ route('backoffice.auth.login') }}">Log in
                here.</a></p>

    </main>

    <div class="modal fade terms-modal" id="termsAndCondition" tabindex="-1" aria-labelledby="termsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam ipsa
                        numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam non amet
                        reprehenderit quisquam, deserunt velit.
                    </p>
                    <p class="mb-3">
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam ipsa
                        numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam non amet
                        reprehenderit quisquam, deserunt velit.
                    </p>
                    <p class="mb-3">
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam ipsa
                        numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam non amet
                        reprehenderit quisquam, deserunt velit.
                    </p>
                    <p class="mb-3">
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam ipsa
                        numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam non amet
                        reprehenderit quisquam, deserunt velit.
                    </p>
                    <p class="mb-3">
                        Lorem ipsum, dolor sit amet consectetur adipisicing elit. Eius consectetur quibusdam ipsa
                        numquam quia mollitia saepe odio deleniti, laudantium atque aut accusamus rerum veniam non amet
                        reprehenderit quisquam, deserunt velit.
                    </p>

                    <div class="form-check terms mt-0">
                        <input class="form-check-input" type="checkbox" id="lorem">
                        <label class="form-check-label" for="lorem">Lorem ipsum dolor sit amet consectetur</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>

</body>

</html>
