@extends('backoffice._layout.main')

@section('content')
    <div class="page">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a class="text-reset"
                        href="{{ route('backoffice.user_account_management.index') }}">User
                        Accounts</a></li>
                <li class="breadcrumb-item active" aria-current="page">Show</li>
            </ol>
        </nav>

        <div class="card detail-card">

            <div class="summary">
                <div class="summary-user">
                    <span class="avatar" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($record->first_name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <h1 class="summary-name text-break mb-0">
                                {{ $record->first_name }} {{ $record->last_name }}
                            </h1>

                            @if ($record->restricted_at)
                                <span class="badge bg-danger-subtle text-danger status-fs border border-danger-subtle">
                                    <i class="bi bi-ban me-1"></i> Restricted
                                </span>
                            @endif
                        </div>
                        <div class="summary-email text-break">{{ $record->email }}</div>
                    </div>
                </div>

                <div class="summary-actions">
                    <a href="{{ route('backoffice.user_account_management.index') }}" class="btn btn-outline-secondary">Go
                        Back</a>

                    <div class="dropdown">
                        <button type="button" class="btn-ellipsis btn btn-brand" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end action-menu">

                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('backoffice.user_account_management.edit', $record->id) }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Edit Account
                                </a>
                            </li>
                            <li>
                                <button class="dropdown-item {{ $record->restricted_at ? 'text-success' : 'text-danger' }}"
                                    type="button" data-bs-toggle="modal" data-bs-target="#confirmationModal">
                                    <i class="bi {{ $record->restricted_at ? 'bi-check-circle text-success' : 'bi-ban text-danger' }}"
                                        aria-hidden="true"></i>
                                    {{ $record->restricted_at ? 'Unrestrict Account' : 'Restrict Account' }}
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table detail-table mb-0">
                    <caption class="visually-hidden">User account details</caption>
                    <thead>
                        <tr>
                            <th scope="col">Field</th>
                            <th scope="col">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Account ID</th>
                            <td>{{ $record->id }}</td>
                        </tr>
                        <tr>
                            <th scope="row">First Name</th>
                            <td class="text-break">{{ $record->first_name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Last Name</th>
                            <td class="text-break">{{ $record->last_name }}</td>
                        </tr>
                        <tr>
                            <th scope="row">Email Address</th>
                            <td class="text-break">
                                {{ $record->email }}
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Created</th>
                            <td>
                                {{ $record->created_at?->format('M d, Y h:i A') ?? '—' }}
                                @if ($record->created_at)
                                    <div class="sub">{{ $record->created_at->diffForHumans() }}</div>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Last Updated</th>
                            <td>
                                {{ $record->updated_at?->format('M d, Y h:i A') ?? '—' }}
                                @if ($record->updated_at)
                                    <div class="sub">{{ $record->updated_at->diffForHumans() }}</div>
                                @endif
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="confirmationModalLabel">
                        <i class="bi bi-shield-check text-primary me-2"></i>
                        {{ $record->restricted_at ? 'Unrestrict' : 'Restrict' }}
                        {{ $record->first_name . ' ' . $record->last_name }}?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <p class="text-secondary mb-0">
                        Are you sure you want to proceed with this action?
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">
                        Cancel
                    </button>
                    <form method="POST"
                        action="{{ route(
                            $record->restricted_at
                                ? 'backoffice.user_account_management.unrestrict'
                                : 'backoffice.user_account_management.restrict',
                            $record->id,
                        ) }}">

                        @csrf
                        <button type="submit"
                            class="btn  {{ $record->restricted_at ? 'btn-success' : 'btn-danger' }} px-4">
                            {{ $record->restricted_at ? 'Unrestrict' : 'Restrict' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('page-styles')
    <style>
        .page {
            max-width: 880px;
            margin: 0 auto;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            margin-bottom: .75rem;
            font-size: .88rem;
            color: var(--ink-muted);
            text-decoration: none;
        }

        .back-link:hover {
            color: #0f766e;
        }

        .detail-card {
            border: 1px solid #d3dfdd;
            border-radius: .6rem;
            box-shadow: 0 1px 2px rgba(15, 42, 40, .06);
            overflow: hidden;
        }

        .status-fs {
            font-size: 10px;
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

        .detail-table tbody td {
            color: var(--ink);
        }

        .detail-table a {
            color: #0f766e;
        }

        .sub {
            margin-top: 2px;
            font-size: .82rem;
            color: var(--ink-muted);
        }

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

            .detail-table thead {
                display: none;
            }

            .detail-table tbody th,
            .detail-table tbody td {
                padding: .75rem 1rem;
            }

            .detail-table tbody th {
                width: 36%;
                white-space: normal;
            }
        }

        .action-menu {
            min-width: 160px;
            padding: .4rem;
            border: 1px solid #d3dfdd;
            border-radius: .5rem;
            box-shadow: 0 8px 24px rgba(15, 42, 40, .15);
            font-size: .9rem;
        }

        .action-menu .dropdown-item {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .5rem .7rem;
            border-radius: .4rem;
            color: #3e5653;
        }

        .action-menu .dropdown-item i {
            color: var(--ink-muted);
        }

        .action-menu .dropdown-item:hover,
        .action-menu .dropdown-item:focus {
            background: #eef5f4;
            color: var(--ink);
        }

        .action-menu .dropdown-item:hover i {
            color: #0f766e;
        }
    </style>
@endsection
