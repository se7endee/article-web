@extends('backoffice._layout.main')

@section('content')
    <div class="detail-page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a class="text-reset"
                        href="{{ route('backoffice.user_account_management.index') }}">User Accounts</a></li>
                <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
        </nav>

        <div class="card detail-card">
            <form method="POST" action="">
                @csrf
                <div class="summary">
                    <div class="summary-user">
                        <span class="avatar" aria-hidden="true"><i class="bi bi-person-plus"></i></span>
                        <div class="min-w-0">
                            <h1 class="summary-name">Create User Account</h1>
                            <div class="summary-email">Add a new user.</div>
                        </div>
                    </div>

                    <div class="summary-actions">
                        <a href="{{ route('backoffice.user_account_management.index') }}"
                            class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-brand">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            <span class="btn-text">Create Account</span>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table detail-table form-table mb-0">
                        <thead>
                            <tr>
                                <th scope="col">Field</th>
                                <th scope="col">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th scope="row"><label for="email">Email Address</label></th>
                                <td>
                                    <input name="email" type="email" id="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}" autocomplete="email">
                                    @error('email')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th scope="row"><label for="first_name">First Name</label></th>
                                <td>
                                    <input name="first_name" type="text" id="first_name"
                                        class="form-control @error('first_name') is-invalid @enderror"
                                        value="{{ old('first_name') }}" autocomplete="first_name">
                                    @error('first_name')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th scope="row"><label for="last_name">Last Name</label></th>
                                <td>
                                    <input name="last_name" type="text" id="last_name"
                                        class="form-control @error('last_name') is-invalid @enderror"
                                        value="{{ old('last_name') }}" autocomplete="last_name">
                                    @error('last_name')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th scope="row"><label for="password">Password</label></th>
                                <td>
                                    <div class="pass-wrap">
                                        <input name="password" type="password" id="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            autocomplete="new-password">
                                        <button type="button" class="toggle-pass"
                                            onclick="togglePassword('password', this)"
                                            aria-label="Toggle password visibility">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="field-error">{{ $message }}</div>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th scope="row"><label for="password_confirmation">Confirm Password</label></th>
                                <td>
                                    <div class="pass-wrap">
                                        <input name="password_confirmation" type="password" id="password_confirmation"
                                            class="form-control @error('password') is-invalid @enderror"
                                            autocomplete="new-password">
                                        <button type="button" class="toggle-pass"
                                            onclick="togglePassword('password_confirmation', this)"
                                            aria-label="Toggle confirm password visibility">
                                            <i class="bi bi-eye" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

                <div class="form-footer"></div>
            </form>
        </div>

    </div>
@endsection

@section('page-styles')
    <style>
        .detail-page {
            max-width: 1000px;
            margin: 0 auto;
        }

        .detail-card {
            border: 1px solid #d3dfdd;
            border-radius: .6rem;
            box-shadow: 0 1px 2px rgba(15, 42, 40, .06);
            overflow: hidden;
        }

        .summary {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid #d3dfdd;
        }

        .summary-user {
            display: flex;
            align-items: center;
            gap: 1rem;
            min-width: 0;
        }

        .min-w-0 {
            min-width: 0;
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

        .summary-actions {
            display: flex;
            gap: .6rem;
        }

        /* ---------- table ---------- */
        .detail-table {
            --bs-table-bg: transparent;
        }

        .detail-table thead th {
            background: #f3f7f6;
            color: var(--ink-muted);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            padding: .65rem 1.5rem;
            border-bottom: 1px solid #d3dfdd;
        }

        .detail-table tbody th,
        .detail-table tbody td {
            padding: .9rem 1.5rem;
            border-color: #e4ecea;
            vertical-align: top;
        }

        .detail-table tbody tr:last-child th,
        .detail-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .detail-table tbody th {
            width: 32%;
            color: #3e5653;
            font-weight: 600;
            white-space: nowrap;
        }

        /* label fills the cell so its text lines up with the input */
        .form-table tbody th label {
            display: block;
            padding-top: .4rem;
            margin: 0;
            font-weight: inherit;
        }

        /* ---------- form controls ---------- */
        .form-table .form-control {
            border-color: #c5d4d1;
            border-radius: .4rem;
            max-width: 460px;
        }

        .form-table .form-control:focus {
            border-color: #14b8a6;
            box-shadow: 0 0 0 .2rem rgba(20, 184, 166, .2);
        }

        .form-table .form-control.is-invalid {
            border-color: #dc2626;
            background-image: none;
        }

        .form-table .form-control.is-invalid:focus {
            box-shadow: 0 0 0 .2rem rgba(220, 38, 38, .15);
        }

        .pass-wrap {
            position: relative;
            max-width: 460px;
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

        /* ---------- footer ---------- */
        .form-footer {
            display: flex;
            justify-content: flex-end;
            gap: .6rem;
            padding: 1rem 1.5rem;
            background: #f3f7f6;
            border-top: 1px solid #d3dfdd;
        }

        /* ---------- buttons ---------- */
        .btn-brand {
            background: #0f766e;
            border-color: #0f766e;
            color: #fff;
        }

        .btn-brand:hover,
        .btn-brand:focus-visible {
            background: #115e59;
            border-color: #115e59;
            color: #fff;
        }

        .btn-brand:disabled {
            background: #0f766e;
            border-color: #0f766e;
            color: #fff;
            opacity: .75;
        }

        @media (max-width: 575.98px) {
            .summary {
                padding: 1rem;
            }

            .summary-actions {
                width: 100%;
            }

            .summary-actions .btn {
                flex: 1;
            }

            .avatar {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                font-size: 1.2rem;
            }

            .form-table thead {
                display: none;
            }

            .form-table,
            .form-table tbody,
            .form-table tr,
            .form-table tbody th,
            .form-table tbody td {
                display: block;
                width: 100%;
            }

            .form-table tbody tr {
                padding: .85rem 1rem;
                border-bottom: 1px solid #e4ecea;
            }

            .form-table tbody tr:last-child {
                border-bottom: 0;
            }

            .form-table tbody th,
            .form-table tbody td {
                padding: 0;
                border: 0;
                white-space: normal;
            }

            .form-table tbody th label {
                padding: 0 0 .35rem;
            }

            .form-table .form-control,
            .pass-wrap {
                max-width: none;
            }

            .form-footer {
                flex-direction: column-reverse;
                padding: 1rem;
            }

            .form-footer .btn {
                width: 100%;
            }
        }
    </style>
@endsection
