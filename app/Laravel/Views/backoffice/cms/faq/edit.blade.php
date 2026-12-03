@extends('backoffice._layout.main')

@section('content')
    <div class="page">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Cms</a></li>
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Frequently Asked
                        Questions Page</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
        </nav>

        <div class="card detail-card">
            <form method="POST" action="">
                @csrf
                <div class="summary">
                    <div class="summary-user">
                        <span class="avatar" aria-hidden="true"><i class="bi bi-question-circle-fill nav-icon"></i></span>
                        <div class="min-w-0">
                            <h1 class="summary-name">
                                Frequently Asked Questions Content
                            </h1>
                            <div class="summary-email">Organize and edit the public sections of your website's about us
                                page.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-1">
                        <a href="{{ route('backoffice.cms.faq.index') }}" class="btn btn-outline-secondary">
                            <span>Cancel</span>
                        </a>
                        <button class="btn btn-brand" type="submit">
                            <span>Save</span>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table detail-table list-table mb-0" id="accountsTable">
                        <tbody>
                            <tr>
                                <th scope="row">
                                    <div class="d-grid gap-4">
                                        <div class="mt-2">
                                            <label class="form-label-ink fs-6 mb-2 mx-1 p-0">Question Field</label>
                                            <input name="title" type="text"
                                                class="form-control row-input @error('title') is-invalid @enderror"
                                                value="{{ old('title', $record->title) }}">
                                            @error('title')
                                                <div class="field-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div>
                                            <label class="form-label-ink fs-6 mb-2 mx-1 p-0">Answer Field</label>
                                            <textarea rows="4" class="form-control @error('content') is-invalid @enderror" name="content">{{ old('content', $record->content) }}</textarea>
                                            @error('content')
                                                <div class="field-error">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </form>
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

        .detail-table {
            --bs-table-bg: transparent;
        }

        .detail-table tbody th,
        .detail-table tbody td {
            padding: .9rem 1.5rem;
            border-color: #e4ecea;
            vertical-align: top;
        }

        .detail-table tbody td {
            color: var(--ink);
            font-size: .93rem;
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

        .col-actions {
            width: 1%;
            white-space: nowrap;
            text-align: right;
        }

        .form-control {
            border-color: #c5d4d1;
            border-radius: .4rem;
        }

        .field-error {
            margin-top: .35rem;
            color: #dc2626;
            font-size: .85rem;
            font-weight: 600;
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

            .avatar {
                width: 48px;
                height: 48px;
                flex-basis: 48px;
                font-size: 1.2rem;
            }
        }
    </style>
@endsection
