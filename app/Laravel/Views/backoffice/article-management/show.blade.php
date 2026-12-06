@extends('backoffice._layout.main')

@section('content')
    <div class="page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a class="text-reset"
                        href="{{ route('backoffice.article_management.index') }}">Article
                        Management</a></li>
                <li class="breadcrumb-item active" aria-current="page">Show</li>
            </ol>
        </nav>

        <div class="card detail-card">

            <div class="summary">
                <div class="summary-user">
                    <span class="avatar" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr($record->user->first_name, 0, 1)) . mb_strtoupper(mb_substr($record->user->last_name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <h1 class="summary-name">{{ $record->title }}</h1>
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

                            @if ($record->is_featured)
                                <span class="status-tag status-active">
                                    <i class="bi bi-star-fill" aria-hidden="true"></i> Featured
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="summary-actions">
                    <a href="{{ route('backoffice.article_management.index') }}" class="btn btn-outline-secondary">Go
                        Back</a>

                    <div class="dropdown">
                        <button type="button" class="btn-ellipsis btn btn-brand" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end action-menu">
                            @if (!$record->trashed())
                                <li>
                                    <button class="dropdown-item" type="button" data-bs-toggle="modal"
                                        data-bs-target="#confirmationModalFeature">
                                        <i class="bi {{ $record->is_featured ? 'bi-star' : 'bi-star-fill' }}"
                                            aria-hidden="true"></i>
                                        {{ $record->is_featured ? 'Unfeature Article' : 'Feature Article' }}
                                    </button>
                                </li>
                            @endif

                            <li>
                                <button class="dropdown-item {{ $record->trashed() ? 'text-success' : 'text-danger' }}"
                                    type="button" data-bs-toggle="modal" data-bs-target="#confirmationModalActive">
                                    <i class="bi {{ $record->trashed() ? 'bi-check-circle text-success' : 'bi-archive text-danger' }}"
                                        aria-hidden="true"></i>
                                    {{ $record->trashed() ? 'Set as Active' : 'Set as Inactive' }}
                                </button>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            <div class="table-responsive">
                <table class="table detail-table mb-0">
                    <caption class="visually-hidden">Article details</caption>
                    <tbody>
                        <tr>
                            <td class="text-break article-body">
                                <figure class="article-figure">
                                    <img src="{{ $record->image_url }}" class="story-img" alt="{{ $record->title }}">
                                </figure>
                                {!! $record->content !!}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmationModalFeature" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="confirmationModalLabel">
                        <i class="bi bi-shield-check text-primary me-2"></i> Set as
                        {{ $record->is_featured ? 'Unfeature' : 'Feature' }} this article?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <p class="text-secondary mb-0">Are you sure you want to proceed with this action?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('backoffice.article_management.feature', $record->id) }}">
                        @csrf
                        <button type="submit" class="btn {{ $record->is_featured ? 'btn-danger' : 'btn-success' }} px-4">
                            {{ $record->is_featured ? 'Unfeature' : 'Feature' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="confirmationModalActive" tabindex="-1" aria-labelledby="confirmationModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-3">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-semibold" id="confirmationModalLabel">
                        <i class="bi bi-shield-check text-primary me-2"></i> Set as
                        {{ $record->trashed() ? 'Active' : 'Inactive' }} this article?
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <p class="text-secondary mb-0">Are you sure you want to proceed with this action?</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                    <form method="POST" action="{{ route('backoffice.article_management.destroy', $record->id) }}">
                        @csrf
                        <button type="submit" class="btn {{ $record->trashed() ? 'btn-success' : 'btn-danger' }} px-4">
                            {{ $record->trashed() ? 'Set as Active' : 'Set as Inactive' }}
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
            max-width: 1000px;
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

        .article-figure {
            margin: 0 0 1.25rem;
            border-radius: .5rem;
            overflow: hidden;
            background: #f3f7f6;
        }

        .story-img {
            display: block;
            width: 100%;
            height: auto;
            max-height: 420px;
            object-fit: cover;
        }

        .article-body img {
            max-width: 100%;
            height: auto;
        }

        .article-body iframe,
        .article-body video {
            max-width: 100%;
        }

        .detail-card {
            border: 1px solid #d3dfdd;
            border-radius: .6rem;
            box-shadow: 0 1px 2px rgba(15, 42, 40, .06);
            overflow: hidden;
        }

        .summary {
            display: flex;
            flex-wrap: nowrap;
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
            flex: 0 0 auto;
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

        .article-meta {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .35rem .9rem;
            margin-top: .25rem;
            font-size: .82rem;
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

        .status-fs {
            font-size: 10px;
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

        .copy-link {
            margin-left: .6rem;
            padding: 0;
            border: 0;
            background: none;
            color: var(--ink-muted);
            font-size: .82rem;
            text-decoration: underline;
            text-underline-offset: 2px;
        }

        .copy-link:hover {
            color: #0f766e;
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
    </style>
@endsection
