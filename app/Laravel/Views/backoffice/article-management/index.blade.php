@extends('backoffice._layout.main')

@section('content')
    <div class="page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Article Management</li>
            </ol>
        </nav>

        <div class="card detail-card">

            <div class="summary">
                <div class="summary-user">
                    <span class="avatar" aria-hidden="true"><i class="bi bi-folder-fill"></i></span>
                    <div class="min-w-0">
                        <h1 class="summary-name">Article Management</h1>
                        <div class="summary-email">Manage article.</div>
                    </div>
                </div>

                <form method="GET" class="summary-actions">
                    <select name="filter" class="form-select w-auto" onchange="this.form.submit()">
                        <option value="latest" @selected($filter === 'latest')>Latest</option>
                        <option value="oldest" @selected($filter === 'oldest')>Oldest</option>
                        <option value="views" @selected($filter === 'views')>Most viewed</option>
                        <option value="inactive" @selected($filter === 'inactive')>Inactive</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table detail-table list-table mb-0" id="accountsTable">
                    <tbody>
                        @forelse ($records as $record)
                            <tr>

                                <td scope="row">
                                    <h5 class="d-flex text-wrap gap-3">

                                        <div class="user-cell">
                                            <span class="avatar-initial" aria-hidden="true">
                                                {{ mb_strtoupper(mb_substr($record->user->first_name, 0, 1)) . mb_strtoupper(mb_substr($record->user->last_name, 0, 1)) }}
                                            </span>

                                        </div>

                                        <div class="d-grid gap-0">

                                            <p class="m-0">
                                                {{ $record->title }}
                                            </p>
                                            <div class="article-meta">
                                                <span class="meta-item">
                                                    <i class="bi bi-person-fill" aria-hidden="true"></i>
                                                    {{ $record->user->first_name }} {{ $record->user->last_name }}
                                                </span>

                                                <span class="meta-item">
                                                    <i class="bi bi-clock" aria-hidden="true"></i>
                                                    {{ $record->created_at->diffForHumans() }}
                                                </span>

                                                <span class="meta-item">
                                                    <i class="bi bi-eye-fill" aria-hidden="true"></i>
                                                    {{ number_format($record->view) }}
                                                </span>

                                                @if ($record->trashed())
                                                    <span class="status-tag status-inactive">
                                                        <i class="bi bi-eye-slash-fill" aria-hidden="true"></i> Inactive
                                                    </span>
                                                @else
                                                    <span class="status-tag status-active">
                                                        <i class="bi bi-check-circle-fill" aria-hidden="true"></i> Active
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </h5>
                                </td>

                                <td class="col-actions">
                                    <div class="dropdown">
                                        <button type="button" class="btn-ellipsis" data-bs-toggle="dropdown"
                                            aria-expanded="false" aria-label="Actions for {{ $record->username }}">
                                            <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end action-menu">
                                            <li>
                                                <a class="dropdown-item"
                                                    href="{{ route('backoffice.article_management.show', $record->id) }}">
                                                    <i class="bi bi-eye" aria-hidden="true"></i> View
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="is-empty">
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="bi bi-people" aria-hidden="true"></i>
                                        <p class="fw-semibold mb-1">No records found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
            @if (method_exists($records, 'hasPages') && $records->hasPages())
                <div class="list-footer">
                    <small class="text-muted">
                        Showing {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}
                    </small>
                    {{ $records->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

    </div>
@endsection

@section('page-styles')
    <style>
        .page {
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

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .35rem .9rem;
            margin-top: .2rem;
            font-size: .78rem;
            color: var(--ink-muted);
        }

        .meta-item {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
        }

        .meta-item i {
            font-size: .85rem;
            color: #7a9692;
        }

        .status-tag {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            padding: .1rem .55rem;
            border-radius: 9999px;
            font-size: .72rem;
            font-weight: 600;
            line-height: 1.5;
        }

        .status-active {
            background: rgba(20, 184, 166, .15);
            color: #0f766e;
        }

        .status-inactive {
            background: rgba(220, 53, 69, .12);
            color: #b02a37;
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
            display: flex;
            align-items: center;
            gap: .6rem;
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
            flex-wrap: wrap;
            align-items: center;
            gap: .6rem;
        }

        .toolbar-select {
            width: auto;
            flex: 0 0 auto;
        }

        .count-pill {
            background: rgba(20, 184, 166, .15);
            color: #0f766e;
            font-size: .75rem;
            font-weight: 700;
            padding: .15rem .6rem;
            border-radius: 9999px;
        }

        .list-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 14px 4px 0;
            margin-top: 16px;
            border-top: 1px solid #e9ecef;
        }

        .list-footer nav .d-sm-flex>div:first-child {
            display: none !important;
        }

        .list-footer nav {
            flex: 0 0 auto;
        }

        .list-footer nav .d-sm-flex {
            justify-content: flex-end !important;
        }

        .list-footer .pagination {
            margin: 0;
            gap: 6px;
        }

        .list-footer .page-link {
            min-width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dee2e6;
            border-radius: 8px !important;
            color: #495057;
            background: #fff;
            font-size: 0.875rem;
            font-weight: 500;
            box-shadow: none;
            transition: all 0.15s ease;
        }

        .list-footer .page-link:hover {
            background: #f1f3f5;
            border-color: #ced4da;
            color: #212529;
        }

        .list-footer .page-link:focus {
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.15);
        }

        .list-footer .page-item.active .page-link {
            background: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            box-shadow: 0 2px 6px rgba(13, 110, 253, 0.3);
        }

        .list-footer .page-item.disabled .page-link {
            background: #f8f9fa;
            color: #adb5bd;
            border-color: #e9ecef;
        }

        @media (max-width: 575.98px) {
            .list-footer {
                justify-content: center;
                text-align: center;
            }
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
            white-space: nowrap;
        }

        .detail-table tbody td {
            padding: .8rem 1.5rem;
            border-color: #e4ecea;
            vertical-align: middle;
            color: var(--ink);
            font-size: .93rem;
        }

        .detail-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .list-table tbody tr[data-row]:hover {
            background: #f7fbfa;
        }

        .col-id {
            width: 30px;
        }

        .col-actions {
            width: 1%;
            white-space: nowrap;
            text-align: right;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: .75rem;
            min-width: 0;
        }

        .user-meta {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .user-name {
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-email-sub {
            display: none;
            font-size: .82rem;
            color: var(--ink-muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .avatar-initial {
            width: 36px;
            height: 36px;
            flex: 0 0 36px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #0f3d3a;
            color: #fff;
            font-weight: 600;
            font-size: .88rem;
        }

        .btn-ellipsis {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--ink-muted);
            font-size: 1.1rem;
        }

        .btn-ellipsis:hover,
        .btn-ellipsis:focus-visible,
        .btn-ellipsis[aria-expanded="true"] {
            background: #e3eeec;
            color: var(--ink);
            outline: 0;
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

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
        }

        .empty-state i {
            font-size: 2.2rem;
            color: #9db8b4;
            display: block;
            margin-bottom: .5rem;
        }

        .list-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            padding: .85rem 1.5rem;
            background: #f3f7f6;
            border-top: 1px solid #d3dfdd;
        }

        .list-footer .pagination {
            margin: 0;
        }

        .list-footer .page-link {
            color: #0f766e;
        }

        .list-footer .page-item.active .page-link {
            background: #0f766e;
            border-color: #0f766e;
            color: #fff;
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

        @media (max-width: 767.98px) {

            .list-table thead,
            {
            display: none;
        }

        .list-table,
        .list-table tbody {
            display: block;
        }

        .table-responsive {
            overflow: visible;
        }

        .list-table tbody tr[data-row] {
            display: flex;
            align-items: center;
            gap: .5rem;
            padding: .85rem 1rem;
            border-bottom: 1px solid #e4ecea;
        }

        .list-table tbody tr[data-row]:last-child {
            border-bottom: 0;
        }

        .list-table tbody tr[data-row] td {
            display: block;
            padding: 0;
            border: 0;
        }

        .list-table tbody tr[data-row] td.col-user {
            flex: 1;
            min-width: 0;
        }

        .list-table tbody tr[data-row] td.col-actions {
            flex: 0 0 auto;
            width: auto;
        }

        .avatar-initial {
            width: 46px;
            height: 46px;
            flex-basis: 46px;
            font-size: 1.05rem;
        }

        .user-cell {
            gap: .85rem;
        }

        .user-email-sub {
            display: block;
            margin-top: 1px;
        }

        .list-table tbody tr.is-empty,
        .list-table tbody tr.is-empty td {
            display: block;
        }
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

            .list-toolbar,
            .list-footer {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .list-search {
                max-width: none;
            }
        }
    </style>
@endsection

@section('page-scripts')
    <script>
        (function() {
            if (window.bootstrap) {
                document.querySelectorAll('#accountsTable [data-bs-toggle="dropdown"]').forEach(function(btn) {
                    new bootstrap.Dropdown(btn, {
                        popperConfig: function(defaultConfig) {
                            defaultConfig.strategy = 'fixed';
                            return defaultConfig;
                        }
                    });
                });
            }
        })();
    </script>
@endsection
