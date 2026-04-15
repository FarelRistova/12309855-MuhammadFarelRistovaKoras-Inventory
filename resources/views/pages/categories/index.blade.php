@extends('layouts.app')

@section('title', 'Category List')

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
            <h1>Category List</h1>
            <a href="{{ route('categories.create') }}" class="btn-primary">
                <i class="bi bi-plus-circle"></i>
                Add Category
            </a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th class="num-col">No</th>
                        <th>Name</th>
                        <th>Division</th>
                        <th>Total Items</th>
                        <th class="action-col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->division }}</td>
                            <td>{{ $category->items_count }}</td>
                            <td style="display:flex; gap:6px;">
                                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('categories.destroy', $category->id) }}"
                                    @if ($category->items_count > 0)
                                        onsubmit="alert('Tidak bisa menghapus kategori ini karena masih memiliki item.'); return false;"
                                    @elseif ($category->items_count == 0)
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    @endif
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                                
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada data category.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
