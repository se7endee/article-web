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

        .login-wrap {
            width: 100%;
            max-width: 440px;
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

        .register-line {
            margin-top: 1.1rem;
            text-align: center;
            font-size: .9rem;
            color: var(--ink-muted);
        }

        .register-line a {
            color: #0f766e;
            font-weight: 600;
        }

        .register-line a:hover {
            color: #115e59;
        }

        @media (max-width: 576px) {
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
    <main class="login-wrap">

        <div class="card detail-card">

            <div class="summary">
                <span class="avatar" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
                <div class="min-w-0">
                    <h1 class="summary-name">Welcome Back, Admin</h1>
                    <div class="summary-email">Sign in to start your session.</div>
                </div>
            </div>

            <form method="POST" action="{{ route('backoffice.auth.authenticate') }}">
                @csrf

                <div class="form-body">

                    @session('notification-msg')
                        <div class="notice alert alert-{{ session('notification-status') }} mb-3" role="alert">
                            {{ $value }}
                        </div>
                    @endsession

                    <div class="field">
                        <label for="loginUsername">Username</label>
                        <input name="username" type="text" id="loginUsername"
                            class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}"
                            autofocus required>
                        @error('username')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="loginPassword">Password</label>
                        <div class="pass-wrap">
                            <input name="password" type="password" id="loginPassword"
                                class="form-control @error('password') is-invalid @enderror"
                                autocomplete="current-password" required>
                            <button type="button" class="toggle-pass" onclick="togglePassword('loginPassword', this)"
                                aria-label="Toggle password visibility">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn btn-brand w-100">
                        <span class="spinner-border spinner-border-sm d-none me-1" role="status"
                            aria-hidden="true"></span>
                        <span class="btn-text">Log in</span>
                    </button>
                </div>
            </form>
        </div>

        <p class="register-line">Don't have an account? <a href="{{ route('backoffice.auth.register') }}">Register
                here.</a></p>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>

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
