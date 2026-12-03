@extends('backoffice._layout.main')

@section('content')
    <div class="page">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-3 fs-6">
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a class="text-reset" href="{{ route('backoffice.dashboard') }}">Cms</a></li>
                <li class="breadcrumb-item active" aria-current="page">Home Page</li>
            </ol>
        </nav>

        <div class="card detail-card">
            <form method="POST" action="">
                @csrf
                <div class="summary">
                    <div class="summary-user">
                        <span class="avatar" aria-hidden="true"><i class="bi bi-house-door-fill"></i></span>
                        <div class="min-w-0">
                            <h1 class="summary-name">
                                Home Page Content
                            </h1>
                            <div class="summary-email">Organize and edit the public sections of your website's landing page.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-1">
                        <button type="submit" form="reset-form" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise" aria-hidden="true"></i>
                        </button>
                        <a href="{{ route('web.home') }}" target="_blank" class="btn btn-outline-secondary">
                            <i class="bi bi-eye" aria-hidden="true"></i>
                            <span>Preview Page</span>
                        </a>
                        <button class="btn btn-brand" type="submit">
                            <span>Save</span>
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table detail-table list-table mb-0" id="accountsTable">
                        <tbody>
                            @foreach ($records as $record)
                                <tr>
                                    @if ($record->position == 0)
                                        <th scope="row"><label>Website Name</label></th>
                                    @else
                                        <th scope="row"><label
                                                class="@if ($record->trashed()) text-decoration-line-through @endif">Section
                                                {{ $record->position }}</label></th>
                                    @endif

                                    <td>
                                        <input name="titles[{{ $record->id }}]" type="text"
                                            class="@if ($record->trashed()) text-decoration-line-through @endif form-control row-input @error('titles.' . $record->id) is-invalid @enderror"
                                            @if ($record->position != 0) readonly @endif
                                            value="{{ old('titles.' . $record->id, $record->title) }}">
                                        @error('titles.' . $record->id)
                                            <div class="field-error">{{ $message }}</div>
                                        @enderror
                                    </td>

                                    <td class="col-actions">
                                        @if ($record->position != 0)
                                            <div class="dropdown">
                                                <button type="button" class="btn-ellipsis" data-bs-toggle="dropdown"
                                                    aria-expanded="false" aria-label="Actions for {{ $record->title }}">
                                                    <i class="bi bi-three-dots-vertical" aria-hidden="true"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end action-menu">
                                                    @if ($record->position > 1)
                                                        <li>
                                                            <button type="submit" form="moveForm" class="dropdown-item"
                                                                formaction="{{ route('backoffice.cms.home.up', $record->id) }}">
                                                                <i class="bi bi-arrow-up" aria-hidden="true"></i> Move Up
                                                            </button>
                                                        </li>
                                                    @endif

                                                    @unless ($loop->last)
                                                        <li>
                                                            <button type="submit" form="moveForm" class="dropdown-item"
                                                                formaction="{{ route('backoffice.cms.home.down', $record->id) }}">
                                                                <i class="bi bi-arrow-down" aria-hidden="true"></i> Move Down
                                                            </button>
                                                        </li>
                                                    @endunless
                                                    <li>
                                                        <button type="button" class="dropdown-item js-edit-row">
                                                            <i class="bi bi-pencil-square" aria-hidden="true"></i>
                                                            <span class="js-edit-label">Edit</span>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <button type="submit" form="hide-section-form"
                                                            class="dropdown-item"
                                                            formaction="{{ route('backoffice.cms.home.hide', $record->id) }}"
                                                            onclick="return confirm('{{ $record->trashed() ? 'Unhide this section?' : 'Are you sure you want to hide this section?' }}');">
                                                            @if ($record->trashed())
                                                                <i class="bi bi-eye" aria-hidden="true"></i> Unhide
                                                            @else
                                                                <i class="bi bi-eye-slash" aria-hidden="true"></i> Hide
                                                            @endif
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                        @else
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>

    </div>
    <form id="moveForm" method="POST">@csrf</form>
    <form method="POST" action="" id="hide-section-form">
        @csrf
    </form>
    <form id="reset-form" method="POST" action="{{ route('backoffice.cms.home.reset') }}"
        onsubmit="return confirm('Reset all home sections to their default titles, order and visibility? This cannot be undone.');">
        @csrf
    </form>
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
            max-width: 560px;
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

    <script>
        document.querySelectorAll('.js-edit-row').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const row = this.closest('tr');
                const input = row.querySelector('.row-input');
                const label = this.querySelector('.js-edit-label');
                const icon = this.querySelector('i');

                input.readOnly = !input.readOnly;

                if (!input.readOnly) {
                    input.focus();
                    input.setSelectionRange(input.value.length, input.value.length);
                    label.textContent = 'Lock';
                    icon.className = 'bi bi-lock';
                } else {
                    label.textContent = 'Edit';
                    icon.className = 'bi bi-pencil-square';
                }
            });
        });
    </script>
@endsection
