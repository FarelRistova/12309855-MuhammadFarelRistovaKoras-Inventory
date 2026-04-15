@extends('layouts.app')

@section('title', 'Create Lending')

@push('styles')
	<style>
		.card {
			background: #fff;
			border: 1px solid var(--border);
			border-radius: var(--radius-md);
			box-shadow: var(--shadow-sm);
			max-width: 620px;
		}

		.card-head {
			padding: 14px 16px;
			border-bottom: 1px solid var(--border);
		}

		.card-head h2 {
			font-family: var(--font-display);
			font-size: 1rem;
			color: var(--navy);
		}

		.card-body {
			padding: 16px;
		}

		.field {
			margin-bottom: 12px;
		}

		.field label {
			display: block;
			font-size: .82rem;
			color: var(--navy);
			font-weight: 700;
			margin-bottom: 6px;
		}

		.field input,
		.field select,
		.field textarea {
			width: 100%;
			padding: 10px 12px;
			border: 1px solid var(--border);
			border-radius: 8px;
			background: #fff;
		}

		.field input:focus,
		.field select:focus,
		.field textarea:focus {
			outline: none;
			border-color: var(--teal);
			box-shadow: 0 0 0 3px rgba(62, 207, 178, .15);
		}

		.error {
			font-size: .78rem;
			color: #ef4444;
			margin-top: 4px;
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
			cursor: pointer;
		}

		.pair-row {
			display: grid;
			grid-template-columns: 1fr 160px auto;
			gap: 10px;
			align-items: end;
			margin-bottom: 10px;
		}

		.btn-more,
		.btn-remove {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			padding: 8px 12px;
			border-radius: 8px;
			font-size: .85rem;
			font-weight: 700;
			border: 1px solid var(--border);
			background: #fff;
			cursor: pointer;
		}

		.btn-remove {
			color: #b91c1c;
		}

		@media(max-width:768px) {
			.pair-row {
				grid-template-columns: 1fr;
			}
		}
	</style>
@endpush

@section('content')
	<section class="card">
		<div class="card-head">
			<h2>Create Lending</h2>
		</div>

		<div class="card-body">
			<form method="POST" action="{{ route('lendings.store') }}">
				@csrf

				<div class="field">
					<label for="name">Name</label>
					<input type="text" id="name" name="name" value="{{ old('name') }}" required>
					@error('name')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<div class="field">
					<label>Items & Total</label>
					@php
						$oldItems = old('item_id', ['']);
						$oldTotals = old('total', ['']);
					@endphp
					<div id="item-total-wrapper">
						@foreach ($oldItems as $i => $oldItem)
							<div class="pair-row">
								<div>
									<select name="item_id[]" required>
										<option value="">Pilih Item</option>
										@foreach ($items as $item)
											<option value="{{ $item->id }}" {{ (string) $oldItem === (string) $item->id ? 'selected' : '' }}>
												{{ $item->name }}
											</option>
										@endforeach
									</select>
								</div>
								<div>
									<input type="number" name="total[]" min="1" value="{{ $oldTotals[$i] ?? '' }}" placeholder="Total" required>
								</div>
								<div>
									@if ($i > 0)
										<button type="button" class="btn-remove" onclick="removePair(this)">Hapus</button>
									@endif
								</div>
							</div>
						@endforeach
					</div>
					<button type="button" class="btn-more" onclick="addPair()">
						<i class="bi bi-plus-circle"></i>
						More
					</button>
					@error('item_id')
						<div class="error">{{ $message }}</div>
					@enderror
					@error('item_id.*')
						<div class="error">{{ $message }}</div>
					@enderror
					@error('total')
						<div class="error">{{ $message }}</div>
					@enderror
					@error('total.*')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<div class="field">
					<label for="description">Ket</label>
					<textarea id="description" name="description" rows="3">{{ old('description') }}</textarea>
					@error('description')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<button type="submit" class="btn-submit">
					<i class="bi bi-check2-circle"></i>
					Save Lending
				</button>
			</form>
		</div>
	</section>

	<script>
		function addPair() {
			const wrapper = document.getElementById('item-total-wrapper');
			const row = document.createElement('div');
			row.className = 'pair-row';
			row.innerHTML = `
				<div>
					<select name="item_id[]" required>
						<option value="">Pilih Item</option>
						@foreach ($items as $item)
							<option value="{{ $item->id }}">{{ $item->name }}</option>
						@endforeach
					</select>
				</div>
				<div>
					<input type="number" name="total[]" min="1" placeholder="Total" required>
				</div>
				<div>
					<button type="button" class="btn-remove" onclick="removePair(this)">Hapus</button>
				</div>
			`;
			wrapper.appendChild(row);
		}

		function removePair(button) {
			button.closest('.pair-row').remove();
		}
	</script>
@endsection
