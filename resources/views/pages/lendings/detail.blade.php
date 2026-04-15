@extends('layouts.app')

@section('title', 'Lending Detail')

@push('styles')
    <style>
        .page-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm)
        }

        .card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 18px;
            border-bottom: 1px solid var(--border)
        }

        .card-head h1,
        .section-title {
            font-family: var(--font-display);
            color: var(--navy)
        }

        .card-head h1 {
            font-size: 1.1rem
        }

        .meta-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            padding: 18px;
            border-bottom: 1px solid var(--border)
        }

        .meta-item {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px 14px;
        }

        .meta-label {
            display: block;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .meta-value {
            font-size: .95rem;
            color: var(--navy);
            font-weight: 700;
        }

        .table-wrap {
            overflow: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px
        }

        th,
        td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            font-size: .88rem;
            text-align: left
        }

        th {
            background: #f8fafc;
            font-family: var(--font-display);
            font-size: .8rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: .5px
        }

        .empty {
            padding: 18px;
            color: var(--muted);
            font-size: .9rem
        }

        .badge-state {
            display: inline-flex;
            align-items: center;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 700;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background: #fef9c3;
            color: #854d0e;
        }
    </style>
@endpush

@section('content')
    <section class="page-card">
        <div class="card-head">
            <h1>Lending Detail</h1>
            <a href="{{ route('items.index') }}" class="btn btn-secondary">Back to Items</a>
        </div>

        <div class="meta-grid">
            <div class="meta-item">
                <span class="meta-label">Item</span>
                <div class="meta-value">{{ $item->name }}</div>
            </div>
            <div class="meta-item">
                <span class="meta-label">Category</span>
                <div class="meta-value">{{ $item->category?->name ?? '-' }}</div>
            </div>
            <div class="meta-item">
                <span class="meta-label">Total Lending</span>
                <div class="meta-value">{{ $lendings->sum('total') }}</div>
            </div>
            <div class="meta-item">
                <span class="meta-label">Total Records</span>
                <div class="meta-value">{{ $lendings->count() }}</div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Total</th>
                        <th>Description</th>
                        <th>Date</th>
                        <th>Returned</th>
                        <th>Return Date</th>
                        <th>Edited By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lendings as $index => $lending)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $lending->name }}</td>
                            <td>{{ $lending->total }}</td>
                            <td>{{ $lending->description ?? '-' }}</td>
                            <td>{{ $lending->created_at?->timezone('Asia/Jakarta')->format('d-m-Y h:i A') ?? '-' }}</td>
                            <td>
                                @if ($lending->returnedItem)
                                    <span class="badge-state badge-success">Returned</span>
                                @else
                                    <span class="badge-state badge-warning">No Returned</span>
                                @endif
                            </td>
                            <td>{{ $lending->returnedItem?->return_date?->timezone('Asia/Jakarta')->format('d-m-Y h:i A') ?? '-' }}</td>
                            <td>{{ $lending->returnedItem->edited_by ?? ($lending->edited_by ?? '-') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty">Belum ada data lending untuk item ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
