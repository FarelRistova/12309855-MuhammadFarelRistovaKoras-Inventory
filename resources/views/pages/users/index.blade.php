@extends('layouts.app')

@section('title', ($title ?? 'User') . ' Account')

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
            <h1>{{ $title ?? 'User' }} Account</h1>

            <div style="display:flex; gap:10px;">
                <a href="{{ route('users.export') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i>
                    Export Excel
                </a>
                <a href="{{ route('users.create') }}" class="btn-primary">
                    <i class="bi bi-plus-circle"></i>
                    Add
                </a>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th class="num-col">No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="action-col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td style="display:flex; gap:6px;">
                                @if (($title ?? '') === 'Admin')
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning">
                                        Edit
                                    </a>
                                @endif
                                @if (($title ?? '') === 'Operator')
                                    <form method="POST" action="{{ route('users.reset-password', $user->id) }}"
                                        onsubmit="return confirm('Reset password akun ini?')" style="display:inline;">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-warning">Reset Password</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                                    onsubmit="return confirm('Anda yakin?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">Belum ada data akun {{ strtolower($title ?? 'user') }}.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
