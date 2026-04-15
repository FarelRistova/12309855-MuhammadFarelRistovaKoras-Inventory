@extends('layouts.app')

@section('title', 'Item List')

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

        .card-head h1 {
            font-family: var(--font-display);
            font-size: 1.1rem;
            color: var(--navy)
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--navy);
            color: #fff;
            padding: 10px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: .88rem
        }

        .table-wrap {
            overflow: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px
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

        .num-col {
            width: 64px
        }

        .action-col {
            width: 120px
        }

        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--muted);
            font-size: .8rem;
            background: #fff
        }

        .empty {
            padding: 18px;
            color: var(--muted);
            font-size: .9rem
        }

        .alert {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 16px;
            color: #166534;
            font-size: .9rem
        }
    </style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <section class="page-card">
        <div class="card-head">
            <h1>Item List</h1>

            @if (auth()->user()->isAdmin())
                <div style="display:flex; gap:10px;">
                    <a href="{{ route('items.export') }}" class="btn btn-success">
                        <i class="bi bi-file-earmark-excel"></i>
                        Export Excel
                    </a>
                    <a href="{{ route('items.create') }}" class="btn-primary">
                        <i class="bi bi-plus-circle"></i>
                        Add Item
                    </a>
                </div>
            @endif
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th class="num-col">No</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Total</th>
                        @if (auth()->user()->isStaff())
                            <th>Available</th>
                            <th>Lending Total</th>
                        @else
                            <th>Repair</th>
                            <th>Lending</th>
                            <th class="action-col">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->category?->name ?? '-' }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->total }}</td>
                            @if (auth()->user()->isStaff())
                                <td>{{ $item->available }}</td>
                                <td>
                                    <a href="{{ route('lendings.detail', $item->id) }}" class="action-btn" style="justify-content:center;">
                                        {{ (int) ($item->lending_total ?? 0) }}
                                    </a>
                                </td>
                            @else
                                <td>{{ $item->repair }}</td>
                                <td>{{ $item->lending_total ?? 0 }}</td>
                                <td style="display:flex; gap:6px;">
                                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('items.destroy', $item->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus item ini?')"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isStaff() ? 6 : 7 }}" class="empty">Belum ada data item.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
