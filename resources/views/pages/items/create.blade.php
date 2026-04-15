@extends('layouts.app')

@section('title', isset($item) && $item ? 'Edit Item' : 'Create Item')

@push('styles')
<style>
	.grid{display:grid;grid-template-columns:340px 1fr;gap:18px}
	.card{background:#fff;border:1px solid var(--border);border-radius:var(--radius-md);box-shadow:var(--shadow-sm)}
	.card-head{padding:14px 16px;border-bottom:1px solid var(--border)}
	.card-head h2{font-family:var(--font-display);font-size:1rem;color:var(--navy)}
	.card-body{padding:16px}
	.field{margin-bottom:12px}
	.field label{display:block;font-size:.82rem;color:var(--navy);font-weight:700;margin-bottom:6px}
	.field input{width:100%;padding:10px 12px;border:1px solid var(--border);border-radius:8px;background:#fff}
	.field input:focus{outline:none;border-color:var(--teal);box-shadow:0 0 0 3px rgba(62,207,178,.15)}
	.error{font-size:.78rem;color:#ef4444;margin-top:4px}
	.btn-submit{width:100%;display:inline-flex;justify-content:center;align-items:center;gap:8px;background:var(--navy);color:#fff;border:none;border-radius:10px;padding:11px 14px;font-weight:700;cursor:pointer}
	.table-wrap{overflow:auto}
	table{width:100%;border-collapse:collapse;min-width:760px}
	th,td{padding:12px 14px;border-bottom:1px solid var(--border);font-size:.88rem;text-align:left}
	th{background:#f8fafc;font-family:var(--font-display);font-size:.8rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px}
	.num-col{width:64px}
	.action-col{width:120px}
	.action-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 10px;border:1px solid var(--border);border-radius:8px;color:var(--muted);font-size:.8rem;background:#fff}
	.empty{padding:18px;color:var(--muted);font-size:.9rem}
	@media(max-width:1000px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="grid">
	<section class="card">
		<div class="card-head">
			<h2>{{ isset($item) && $item ? 'Edit Item' : 'Add Item' }}</h2>
		</div>
		<div class="card-body">
			<form method="POST" action="{{ isset($item) && $item ? route('items.update', $item->id) : route('items.store') }}">
				@csrf
				@if(isset($item) && $item)
					@method('PUT')
				@endif

				<div class="field">
					<label for="category_id">Category</label>
					<select class="form-select" id="category_id" name="category_id">
						<option value="">Pilih Kategori</option>
						@foreach ($categories as $category)
							<option value="{{ $category->id }}" {{ old('category_id', $item->category_id ?? '') == $category->id ? 'selected' : '' }}>
								{{ $category->name }}
							</option>
						@endforeach
					</select>
					@error('category_id')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<div class="field">
					<label for="name">Name</label>
					<input type="text" id="name" name="name" value="{{ old('name', $item->name ?? '') }}">
					@error('name')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<div class="field">
					<label for="total">Total</label>
					<input type="number" id="total" name="total" value="{{ old('total', $item->total ?? '') }}">
					@error('total')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				@if(isset($item) && $item)
					<div class="field">
						<label for="repair">Repair<span style="color: goldenrod">(currently: {{ $item->repair }})</span></label>
						<input type="number" id="repair" name="repair" value="{{ old('repair', $item->repair ?? '') }}">
						@error('repair')
							<div class="error">{{ $message }}</div>
						@enderror
					</div>
				@endif

				<button type="submit" class="btn-submit">
					<i class="bi bi-check2-circle"></i>
					{{ isset($item) && $item ? 'Update Item' : 'Save Item' }}
				</button>
			</form>
		</div>
	</section>

	<section class="card">
		<div class="card-head">
			<h2>Data Item</h2>
		</div>
		<div class="table-wrap">
			<table>
				<thead>
					<tr>
						<th class="num-col">No</th>
						<th>Category</th>
						<th>Name</th>
						<th>Total</th>
						<th>Repair</th>
						<th>Lending</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($items as $index => $row)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $row->category?->name ?? '-' }}</td>
							<td>{{ $row->name }}</td>
							<td>{{ $row->total }}</td>
							<td>{{ $row->repair }}</td>
							<td>{{ $row->lending }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="6" class="empty">Belum ada data item.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</section>
</div>
@endsection
