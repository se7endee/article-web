@extends('portal._layout.main')

@section('content')
    <div class="page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3">
                <li class="breadcrumb-item"><a href="{{ route('portal.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profile</li>
            </ol>
        </nav>

        <header class="page-head">
            <div class="page-user">
                <span class="avatar">
                    {{ mb_substr($record->first_name, 0, 1) . '' . mb_substr($record->last_name, 0, 1) }}
                </span>
                <div class="min-w-0">
                    <h1 class="page-title text-break">{{ $record->first_name . ' ' . $record->last_name }}</h1>
                    <p class="page-sub text-break">{{ $record->email }}</p>
                </div>
            </div>

            <div class="page-actions">
                <a href="{{ route('portal.dashboard') }}" class="btn-outline-ink">Go Back</a>
                <a href="{{ route('portal.profile_management.edit', $record->id) }}" class="btn-primary-ink">Edit
                    account</a>
            </div>
        </header>

        <div>
            <div>
                <div class="block-head">
                    <h2 class="block-title">Account details</h2>
                </div>

                <dl class="detail-list">
                    <div class="detail-row">
                        <dt>Account ID</dt>
                        <dd>{{ $record->id }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>First Name</dt>
                        <dd class="text-break">{{ $record->first_name }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Last Name</dt>
                        <dd class="text-break">{{ $record->last_name }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Email address</dt>
                        <dd class="text-break">{{ $record->email }}</dd>
                    </div>
                    <div class="detail-row">
                        <dt>Created</dt>
                        <dd>
                            {{ $record->created_at?->format('M d, Y h:i A') ?? '—' }}
                            @if ($record->created_at)
                                <div class="sub">{{ $record->created_at->diffForHumans() }}</div>
                            @endif
                        </dd>
                    </div>
                    <div class="detail-row">
                        <dt>Last updated</dt>
                        <dd>
                            {{ $record->updated_at?->format('M d, Y h:i A') ?? '—' }}
                            @if ($record->updated_at)
                                <div class="sub">{{ $record->updated_at->diffForHumans() }}</div>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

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

        .page-kicker {
            margin: 0 0 .5rem;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .14em;
            text-transform: uppercase;
            color: var(--accent);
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
            margin: 0 0 0;
            color: var(--ink-soft);
            font-size: .95rem;
        }

        .page-actions {
            display: flex;
            gap: .6rem;
        }

        .btn-primary-ink,
        .btn-outline-ink {
            display: inline-block;
            border-radius: 3px;
            padding: .55rem 1rem;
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

        .detail-list {
            margin: 0;
        }

        .detail-row {
            display: grid;
            grid-template-columns: 200px 1fr;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--rule);
        }

        .detail-row:last-child {
            border-bottom: 0;
        }

        .detail-row dt {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink-faint);
            padding-top: .2rem;
        }

        .detail-row dd {
            margin: 0;
            color: var(--ink);
        }

        .sub {
            margin-top: 2px;
            font-size: .82rem;
            color: var(--ink-soft);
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

        @media (max-width: 575.98px) {
            .page-actions {
                width: 100%;
            }

            .page-actions a {
                flex: 1;
            }

            .detail-row {
                grid-template-columns: 1fr;
                gap: .15rem;
                padding: .85rem 0;
            }

            .avatar {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                font-size: 1.3rem;
            }
        }
    </style>
@endsection
