@extends('layouts.app')

@section('title', isset($category) && $category ? 'Edit Category' : 'Create Category')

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
			<h2>{{ isset($category) && $category ? 'Edit Category' : 'Create Category' }}</h2>
		</div>
		<div class="card-body">
			<form method="POST" action="{{ isset($category) && $category ? route('categories.update', $category->id) : route('categories.store') }}">
				@csrf
				@if(isset($category) && $category)
					@method('PUT')
				@endif

				<div class="field">
					<label for="name">Name</label>
					<input type="text" id="name" name="name" value="{{ old('name', $category->name ?? '') }}">
					@error('name')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<div class="field">
					<label for="division">Division</label>
					<select class="form-select" id="division" name="division">
						<option value="">Pilih Division</option>
						<option value="Sarpras" {{ old('division', $category->division ?? '') == 'Sarpras' ? 'selected' : '' }}>Sarpras</option>
						<option value="Tata Usaha" {{ old('division', $category->division ?? '') == 'Tata Usaha' ? 'selected' : '' }}>Tata Usaha</option>
						<option value="Tefa" {{ old('division', $category->division ?? '') == 'Tefa' ? 'selected' : '' }}>Tefa</option>
					</select>
					@error('division')
						<div class="error">{{ $message }}</div>
					@enderror
				</div>

				<button type="submit" class="btn-submit">
					<i class="bi bi-check2-circle"></i>
					{{ isset($category) && $category ? 'Update Category' : 'Add Category' }}
				</button>
			</form>
		</div>
	</section>

	<section class="card">
		<div class="card-head">
			<h2>Data Category</h2>
		</div>
		<div class="table-wrap">
			<table>
				<thead>
					<tr>
						<th class="num-col">No</th>
						<th>Name</th>
						<th>Division</th>
						<th>Total Items</th>
					</tr>
				</thead>
				<tbody>
					@forelse ($categories as $index => $category)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $category->name }}</td>
							<td>{{ $category->division }}</td>
							<td>{{ $category->items_count }}</td>
						</tr>
					@empty
						<tr>
							<td colspan="4" class="empty">Belum ada data category.</td>
						</tr>
					@endforelse
				</tbody>
			</table>
		</div>
	</section>
</div>
@endsection
