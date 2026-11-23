@extends('backoffice._layout.main')

@section('content')
    <div class="page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
            </ol>
        </nav>

        <div class="card detail-card mb-4">
            <div class="summary">
                <div class="summary-user">
                    <span class="avatar" aria-hidden="true">
                        {{ mb_strtoupper(mb_substr(auth()->user()->username ?? 'A', 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <h1 class="summary-name text-break">
                            Welcome back
                        </h1>
                        <div class="summary-email text-break">{{ now()->format('l, M d, Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card detail-card stat-card h-100">
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value">{{ $user_count }}</div>
                    <div class="sub">All registered accounts</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card detail-card stat-card h-100">
                    <div class="stat-label">New This Month</div>
                    <div class="stat-value">{{ $user_this_month }}</div>
                    <div class="sub">Accounts created in {{ now()->format('F') }}</div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card detail-card stat-card h-100">
                    <div class="stat-label">Last Updated</div>
                    <div class="stat-value stat-value-sm">{{ now()->format('M d, Y h:i A') }}</div>
                    <div class="sub">{{ now()->diffForHumans() }}</div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('page-styles')
    <style>
        .page {
            max-width: 1080px;
            margin: 0 auto;
        }

        .min-w-0 {
            min-width: 0;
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
        }

        .summary-user {
            display: flex;
            align-items: center;
            gap: 1rem;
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

        .stat-card {
            padding: 1.1rem 1.5rem;
        }

        .stat-label {
            color: var(--ink-muted);
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
        }

        .stat-value {
            margin-top: .35rem;
            font-size: 1.9rem;
            font-weight: 600;
            line-height: 1.15;
            color: var(--ink);
        }

        .stat-value-sm {
            font-size: 1.2rem;
            padding-top: .5rem;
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
            .avatar {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                font-size: 1.2rem;
            }

            .stat-card {
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
@endsection
