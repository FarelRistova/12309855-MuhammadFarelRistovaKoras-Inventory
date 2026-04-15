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

        .return-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .55);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            z-index: 9999;
        }

        .return-modal.open {
            display: flex;
        }

        .return-modal-card {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(15, 23, 42, .25);
            overflow: hidden;
        }

        .return-modal-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 18px;
            border-bottom: 1px solid var(--border);
        }

        .return-modal-head h2 {
            font-family: var(--font-display);
            font-size: 1rem;
            color: var(--navy)
        }

        .return-modal-body {
            padding: 18px;
        }

        .return-modal-body label {
            display: block;
            font-size: .85rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .return-modal-body textarea {
            width: 100%;
            min-height: 110px;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 14px;
            resize: vertical;
            font-family: inherit;
        }

        .return-modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 16px;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--muted);
            font-weight: 700;
        }
    </style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <section class="page-card">
        <div class="card-head">
            <h1>Lending List</h1>

            <div style="display:flex; gap:10px;">
                <a href="{{ route('lendings.export') }}" class="btn btn-success">
                    <i class="bi bi-file-earmark-excel"></i>
                    Export Excel
                </a>
                <a href="{{ route('lendings.create') }}" class="btn-primary">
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
                        <th>Item</th>
                        <th>Total</th>
                        <th>Name</th>
                        <th>Ket.</th>
                        <th>Date</th>
                        <th>Returned</th>
                        <th>Edited By</th>
                        <th class="action-col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lendings as $index => $lending)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $lending->item?->name ?? '-' }}</td>
                            <td>{{ $lending->total }}</td>
                            <td>{{ $lending->name }}</td>
                            <td>{{ $lending->description ?? '-' }}</td>
                            <td>{{ $lending->created_at?->timezone('Asia/Jakarta')->format('d-m-Y h:i A') ?? '-' }}</td>
                            <td>
                                @if (!$lending->returnedItem)
                                    <span class="badge text-bg-warning">No Returned</span>
                                @else
                                    <span class="badge text-bg-success">Returned
                                        ({{ \Carbon\Carbon::parse($lending->returnedItem->return_date, 'UTC')->timezone('Asia/Jakarta')->format('d-m-Y h:i A') }})
                                    </span>
                                @endif
                            </td>
                            <td>{{ $lending->returnedItem->edited_by ?? ($lending->edited_by ?? '-') }}</td>
                            <td style="display:flex; gap:6px;">
                                @if (!$lending->returnedItem)
                                    <button type="button" class="btn btn-warning btn-return"
                                        data-return-url="{{ route('lendings.returned', $lending->id) }}"
                                        data-lending-name="{{ $lending->name }}">
                                        Returned
                                    </button>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty">Belum ada data lending.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="return-modal" id="returnModal" aria-hidden="true">
        <div class="return-modal-card" role="dialog" aria-modal="true" aria-labelledby="returnModalTitle">
            <div class="return-modal-head">
                <h2 id="returnModalTitle">Return Lending</h2>
                <button type="button" class="btn-secondary" id="closeReturnModal">Close</button>
            </div>
            <form method="POST" id="returnForm">
                @csrf
                @method('PUT')
                <div class="return-modal-body">
                    <p id="returnModalCaption" style="margin-bottom:12px;color:var(--muted);font-size:.9rem;"></p>
                    <label for="returnDescription">Description <span
                            style="font-weight:400;color:var(--muted);">(optional)</span></label>
                    <textarea id="returnDescription" name="description" placeholder="Isi catatan pengembalian jika ada"></textarea>
                    @error('description')
                        <div class="error" style="color:#ef4444;margin-top:6px;font-size:.8rem;">{{ $message }}</div>
                    @enderror
                    <div class="return-modal-actions">
                        <button type="button" class="btn-secondary" id="cancelReturnModal">Cancel</button>
                        <button type="submit" class="btn btn-warning">Save Return</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('returnModal');
            const form = document.getElementById('returnForm');
            const caption = document.getElementById('returnModalCaption');
            const description = document.getElementById('returnDescription');
            const openButtons = document.querySelectorAll('.btn-return');
            const closeButtons = [
                document.getElementById('closeReturnModal'),
                document.getElementById('cancelReturnModal'),
            ];

            const closeModal = () => {
                modal.classList.remove('open');
                form.setAttribute('action', '#');
                caption.textContent = '';
                description.value = '';
            };

            openButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    form.setAttribute('action', button.dataset.returnUrl);
                    caption.textContent =
                        `Submit pengembalian untuk ${button.dataset.lendingName}. Description boleh dikosongkan.`;
                    modal.classList.add('open');
                    description.focus();
                });
            });

            closeButtons.forEach((button) => {
                button.addEventListener('click', closeModal);
            });

            modal.addEventListener('click', (event) => {
                if (event.target === modal) {
                    closeModal();
                }
            });

            @if (session('open_return_modal'))
                modal.classList.add('open');
                caption.textContent = 'Periksa kembali data pengembalian lalu simpan lagi.';
            @endif
        });
    </script>
@endpush
