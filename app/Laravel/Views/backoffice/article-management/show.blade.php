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
                        <h1 class="summary-name text-break">{{ $record->title }}</h1>
                        <div class="sub text-break m-0"> By
                            {{ $record->user->first_name . ' ' . $record->user->last_name }} &middot;
                            {{ $record->created_at->diffForHumans() }} &middot;
                            <i class="bi bi-eye-fill mx-1"></i>{{ $record->view }}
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

                            <li>
                                <a class="dropdown-item"
                                    href="{{ route('backoffice.user_account_management.edit', $record->id) }}">
                                    <i class="bi bi-pencil-square" aria-hidden="true"></i> Feature this Article
                                </a>
                            </li>
                            <li>
                                <button class="dropdown-item" type="button" data-bs-toggle="modal"
                                    data-bs-target="#confirmationModal">
                                    <i class="bi {{ $record->trashed() ? 'bi-check-circle text-success' : 'bi-ban text-danger' }}"
                                        aria-hidden="true"></i>
                                    {{ $record->trashed() ? 'Archive Article' : 'Unarchive Article' }}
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
