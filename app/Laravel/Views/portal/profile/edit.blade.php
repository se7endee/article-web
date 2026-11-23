@extends('portal._layout.main')

@section('content')
    <div class="page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('portal.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('portal.profile_management.show') }}">Profile</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>

        <header class="page-head">
            <div class="page-user">
                <span class="avatar" aria-hidden="true">
                    {{ mb_substr($record->first_name, 0, 1) . '' . mb_substr($record->last_name, 0, 1) }}
                </span>
                <div class="min-w-0">
                    <h1 class="page-title text-break">{{ $record->first_name . ' ' . $record->last_name }}</h1>
                    <p class="page-sub text-break">{{ $record->email }}</p>
                </div>
            </div>
        </header>

        <form method="POST" action="{{ route('portal.profile_management.') }}">
            @csrf

            <div class="block-head">
                <h2 class="block-title">Account details</h2>
            </div>

            <div class="form-list">
                <div class="form-row-ink">
                    <label for="editEmail" class="form-label-ink">Email address</label>
                    <div class="form-field">
                        <input name="email" type="email" id="editEmail"
                            class="form-control field-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $record->email) }}" autocomplete="email" required>
                        @error('email')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row-ink">
                    <label for="editFirstname" class="form-label-ink">First Name</label>
                    <div class="form-field">
                        <input name="first_name" type="text" id="editFirstname"
                            class="form-control field-control @error('first_name') is-invalid @enderror"
                            value="{{ old('first_name', $record->first_name) }}" autocomplete="first_name" required>
                        @error('first_name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row-ink">
                    <label for="editLastname" class="form-label-ink">Last Name</label>
                    <div class="form-field">
                        <input name="last_name" type="text" id="editLastname"
                            class="form-control field-control @error('last_name') is-invalid @enderror"
                            value="{{ old('last_name', $record->last_name) }}" autocomplete="last_name" required>
                        @error('last_name')
                            <div class="field-error">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row-ink">
                    <label for="editPassword" class="form-label-ink">New password</label>
                    <div class="form-field">
                        <div class="pass-wrap">
                            <input name="password" type="password" id="editPassword"
                                class="form-control field-control @error('password') is-invalid @enderror"
                                autocomplete="new-password">
                            <button type="button" class="toggle-pass" onclick="togglePassword('editPassword', this)"
                                aria-label="Toggle password visibility">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="field-error">{{ $message }}</div>
                        @else
                            <div class="field-hint">Leave blank to keep the current password.</div>
                        @enderror
                    </div>
                </div>

                <div class="form-row-ink">
                    <label for="editPasswordConfirm" class="form-label-ink">Confirm password</label>
                    <div class="form-field">
                        <div class="pass-wrap">
                            <input name="password_confirmation" type="password" id="editPasswordConfirm"
                                class="form-control field-control @error('password') is-invalid @enderror"
                                autocomplete="new-password">
                            <button type="button" class="toggle-pass" onclick="togglePassword('editPasswordConfirm', this)"
                                aria-label="Toggle confirm password visibility">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <a href="{{ route('portal.profile_management.show') }}" class="btn-outline-ink">Cancel</a>
                <button type="submit" class="btn-primary-ink">
                    <span class="spinner-border spinner-border-sm d-none me-1" role="status" aria-hidden="true"></span>
                    <span class="btn-text">Update profile</span>
                </button>
            </div>
        </form>

    </div>
@endsection

@section('page-styles')
    <style>
        .page {
            --paper: #faf8f4;
            --ink: #1c1b19;
            --ink-soft: #5f5c55;
            --ink-faint: #8d897c;
            --rule: #dcd7cc;
            --accent: #9b2f1d;
            --accent-dark: #7b2314;
            --panel: #20251f;
            --serif: "Source Serif 4", Georgia, "Times New Roman", serif;

            max-width: 960px;
            margin: 0 auto;
            color: var(--ink);
        }

        .min-w-0 {
            min-width: 0;
        }

        .breadcrumb {
            font-size: .82rem;
        }

        .breadcrumb a {
            color: var(--ink-soft);
            text-underline-offset: 3px;
        }

        .breadcrumb a:hover {
            color: var(--accent);
        }

        .breadcrumb-item.active {
            color: var(--ink);
        }

        .page-kicker {
            margin: 0 0 .5rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--accent);
        }

        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
            padding-bottom: 1.25rem;
            border-bottom: 2px solid var(--ink);
            margin-bottom: 1rem;
        }

        .page-user {
            display: flex;
            align-items: center;
            gap: 1.1rem;
            min-width: 0;
        }

        .avatar {
            width: 64px;
            height: 64px;
            flex: 0 0 64px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--ink);
            color: #fff;
            font-family: var(--serif);
            font-size: 1.75rem;
            font-weight: 600;
        }

        .page-title {
            margin: 0;
            font-family: var(--serif);
            font-weight: 600;
            font-size: clamp(1.8rem, 3.5vw, 2.4rem);
            line-height: 1.1;
            letter-spacing: -.02em;
        }

        .page-sub {
            margin: 0;
            color: var(--ink-soft);
            font-size: .95rem;
        }

        .btn-primary-ink,
        .btn-outline-ink {
            display: inline-block;
            border-radius: 3px;
            padding: .6rem 1.1rem;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            text-align: center;
            transition: background .15s ease, border-color .15s ease, color .15s ease;
        }

        .btn-primary-ink {
            background: var(--ink);
            border: 1px solid var(--ink);
            color: #fff;
        }

        .btn-primary-ink:hover,
        .btn-primary-ink:focus-visible {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
        }

        .btn-primary-ink:disabled {
            background: var(--ink);
            border-color: var(--ink);
            color: #fff;
            opacity: .7;
        }

        .btn-outline-ink {
            background: transparent;
            border: 1px solid #c9c3b6;
            color: var(--ink);
        }

        .btn-outline-ink:hover,
        .btn-outline-ink:focus-visible {
            border-color: var(--ink);
            color: var(--ink);
        }

        .block-head {
            padding-bottom: .6rem;
            border-bottom: 1px solid var(--ink);
        }

        .block-title {
            margin: 0;
            font-family: var(--serif);
            font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: -.01em;
        }

        .form-row-ink {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 1rem;
            padding: 1rem 0;
        }

        .form-label-ink {
            margin: 0;
            padding-top: .7rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink-faint);
        }

        .form-field {
            min-width: 0;
        }

        .field-control {
            max-width: 460px;
            border: 1px solid #c9c3b6;
            border-radius: 3px;
            background: #fff;
            padding: .65rem .8rem;
            font-size: .95rem;
            color: var(--ink);
        }

        .field-control:focus {
            border-color: var(--ink);
            box-shadow: 0 0 0 3px rgba(28, 27, 25, .1);
            background: #fff;
        }

        .field-control.is-invalid {
            border-color: var(--accent);
            background-image: none;
        }

        .field-control.is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(155, 47, 29, .15);
        }

        .pass-wrap {
            position: relative;
            max-width: 460px;
        }

        .pass-wrap .field-control {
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
            color: var(--ink-soft);
        }

        .toggle-pass:hover,
        .toggle-pass:focus-visible {
            background: #efebe2;
            color: var(--ink);
            outline: 0;
        }

        .field-error {
            margin-top: .4rem;
            color: var(--accent);
            font-size: .85rem;
            font-weight: 600;
        }

        .field-hint {
            margin-top: .4rem;
            color: var(--ink-soft);
            font-size: .82rem;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: .6rem;
            padding-top: 1.25rem;
            border-top: 2px solid var(--ink);
        }

        @media (max-width: 575.98px) {
            .avatar {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                font-size: 1.3rem;
            }

            .form-row-ink {
                grid-template-columns: 1fr;
                gap: .35rem;
                padding: .9rem 0;
            }

            .form-label-ink {
                padding-top: 0;
            }

            .field-control,
            .pass-wrap {
                max-width: none;
            }

            .form-footer {
                flex-direction: column-reverse;
            }

            .form-footer a,
            .form-footer button {
                width: 100%;
            }
        }
    </style>
@endsection

@section('page-scripts')
@endsection
