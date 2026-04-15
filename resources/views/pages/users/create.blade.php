@extends('layouts.app')

@section('title', isset($user) && $user ? 'Edit User' : 'Create User')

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

        .card-body {
            padding: 16px
        }

        .field {
            margin-bottom: 12px
        }

        .field label {
            display: block;
            font-size: .82rem;
            color: var(--navy);
            font-weight: 700;
            margin-bottom: 6px
        }

        .field input,
        .field select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            background: #fff
        }

        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(62, 207, 178, .15)
        }

        .error {
            font-size: .78rem;
            color: #ef4444;
            margin-top: 4px
        }

        .help {
            font-size: .8rem;
            color: var(--muted);
            margin-top: 6px
        }

        .btn-submit {
            width: 100%;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            background: var(--navy);
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 11px 14px;
            font-weight: 700;
            cursor: pointer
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

    <section class="page-card" style="max-width:560px;">
        <div class="card-head">
            <h1>{{ isset($user) && $user ? 'Edit User' : 'Create User' }}</h1>
        </div>

        <div class="card-body">
            @php
                $isEditing = isset($user) && $user;
                $isProfilePage = request()->routeIs('profile.*');
                $formAction = $isEditing
                    ? ($isProfilePage
                        ? route('profile.update')
                        : route('users.update', $user->id))
                    : route('users.store');
            @endphp
            <form method="POST" action="{{ $formAction }}">
                @csrf
                @if ($isEditing)
                    @method('PUT')
                @endif

                <div class="field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name ?? '') }}"
                        required>
                    @error('name')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                        required>
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                @if (!$isEditing)
                    <div class="field">
                        <label for="role">Role</label>
                        <select id="role" name="role" required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                        @error('role')
                            <div class="error">{{ $message }}</div>
                        @enderror
                        <div class="help">Password otomatis: 4 karakter awal email + id user.</div>
                    </div>
                @else
                    <div class="field">
                        <label for="new_password">
                            New Password <span style="color: goldenrod">(optional)</span>
                        </label>
                        <input type="password" id="new_password" name="new_password">
                        @error('new_password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                <button type="submit" class="btn-submit">
                    <i class="bi bi-check2-circle"></i>
                    {{ $isEditing ? ($isProfilePage ? 'Update Profile' : 'Update User') : 'Save User' }}
                </button>
            </form>
        </div>
    </section>
@endsection
