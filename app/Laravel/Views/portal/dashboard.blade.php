@extends('portal._layout.main')

@section('content')
    <div class="page-head">
        <div>
            <h1 class="page-title">Dashboard Overview</h1>
            <p class="page-date">{{ now()->format('l, j F Y') }}</p>
        </div>
        <a href="#" class="btn-primary-ink">Lorem ipsum</a>
    </div>

    <div class="figures">
        <div class="figure">
            <div class="figure-label">Lorem Ipsum</div>
            <div class="figure-value">0</div>
            <div class="figure-note">+0 Lorem ipsum</div>
        </div>
        <div class="figure">
            <div class="figure-label">Lorem Ipsum</div>
            <div class="figure-value">0</div>
            <div class="figure-note">+0 Lorem ipsum</div>
        </div>
        <div class="figure">
            <div class="figure-label">Lorem Ipsum</div>
            <div class="figure-value">0</div>
            <div class="figure-note">+0 Lorem ipsum</div>
        </div>
        <div class="figure">
            <div class="figure-label">Lorem Ipsum</div>
            <div class="figure-value">0</div>
            <div class="figure-note">+0 Lorem ipsum</div>
        </div>
    </div>
@endsection

{{-- @section('page-styles')
    <style>
        .page-head {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding-bottom: 1.25rem;
            border-bottom: 2px solid var(--ink);
            margin-bottom: 1.75rem;
        }

        .page-title {
            font-family: var(--serif);
            font-weight: 600;
            font-size: clamp(1.7rem, 3vw, 2.2rem);
            letter-spacing: -.02em;
            line-height: 1.1;
            margin: 0;
        }

        .page-date {
            color: var(--ink-soft);
            font-size: .875rem;
            margin: .35rem 0 0;
        }

        .btn-primary-ink {
            background: var(--ink);
            color: #fff;
            border: 0;
            border-radius: 3px;
            padding: .55rem 1rem;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            transition: background .15s ease;
        }

        .btn-primary-ink:hover {
            background: var(--accent);
            color: #fff;
        }

        .figures {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            border: 1px solid var(--rule);
            background: var(--surface);
            margin-bottom: 2rem;
        }

        .figure {
            padding: 1.1rem 1.25rem;
            border-left: 1px solid var(--rule);
        }

        .figure:first-child {
            border-left: 0;
        }

        .figure-label {
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink-faint);
        }

        .figure-value {
            font-family: var(--serif);
            font-weight: 600;
            font-size: 2rem;
            line-height: 1.15;
            letter-spacing: -.02em;
            margin: .35rem 0 .15rem;
        }

        .figure-note {
            font-size: .8rem;
            color: var(--ink-soft);
        }

        @media (max-width: 991.98px) {
            .figures {
                grid-template-columns: repeat(2, 1fr);
            }

            .figure:nth-child(3) {
                border-left: 0;
            }

            .figure:nth-child(n+3) {
                border-top: 1px solid var(--rule);
            }
        }

        .block-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            padding-bottom: .6rem;
            border-bottom: 1px solid var(--ink);
            margin-bottom: .25rem;
        }

        .block-title {
            font-family: var(--serif);
            font-weight: 600;
            font-size: 1.2rem;
            letter-spacing: -.01em;
            margin: 0;
        }

        .block-link {
            font-size: .82rem;
            color: var(--accent);
            text-underline-offset: 3px;
        }

        .article-table {
            width: 100%;
            border-collapse: collapse;
        }

        .article-table th {
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--ink-faint);
            padding: .75rem .75rem .5rem 0;
            border-bottom: 1px solid var(--rule);
            white-space: nowrap;
        }

        .article-table td {
            padding: .85rem .75rem .85rem 0;
            border-bottom: 1px solid var(--rule);
            vertical-align: top;
        }

        .article-table tr:last-child td {
            border-bottom: 0;
        }

        .article-title {
            font-family: var(--serif);
            font-weight: 500;
            font-size: 1.02rem;
            line-height: 1.3;
            color: var(--ink);
            text-decoration: none;
        }

        .article-title:hover {
            color: var(--accent);
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .cell-muted {
            color: var(--ink-soft);
            font-size: .875rem;
            white-space: nowrap;
        }

        .status {
            display: inline-block;
            font-size: .7rem;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            padding: .15rem .45rem;
            border: 1px solid var(--rule);
            border-radius: 2px;
            color: var(--ink-soft);
            white-space: nowrap;
        }

        .status-published {
            color: var(--ink);
            border-color: var(--ink);
        }

        .status-review {
            color: var(--accent);
            border-color: var(--accent);
        }

        .plain-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .plain-list li {
            padding: .85rem 0;
            border-bottom: 1px solid var(--rule);
        }

        .plain-list li:last-child {
            border-bottom: 0;
        }

        .list-title {
            font-family: var(--serif);
            font-weight: 500;
            line-height: 1.3;
            color: var(--ink);
            text-decoration: none;
            display: block;
        }

        a.list-title:hover {
            color: var(--accent);
        }

        .list-meta {
            font-size: .8rem;
            color: var(--ink-soft);
            margin-top: .2rem;
        }

        .activity-text {
            font-size: .9rem;
            line-height: 1.4;
        }
    </style>
@endsection --}}
