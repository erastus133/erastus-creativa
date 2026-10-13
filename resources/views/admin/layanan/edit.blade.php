@extends('admin.layanan.layanan')

@section('layanan_header_title', 'Edit Creative Service')
@section('layanan_header_subtitle', 'Update the service information in the Creativa Studio catalogue.')
@section('layanan_section_title', 'Edit Service Details')
@section('layanan_section_description', 'Update the service details and availability.')

@section('layanan_content')
	@if ($errors->any())
		<div class="alert alert-danger" role="alert">
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<div class="row">
		<div class="col-md-8 col-md-offset-2">
			<form action="{{ route('admin.layanan.update', $layanan) }}" method="POST" id="form-wrap" class="service-form">
				@csrf
				@method('PUT')

				<div class="row form-group">
					<div class="col-md-12">
						<label for="nama_layanan">Service Name</label>
						<input type="text" name="nama_layanan" id="nama_layanan" class="form-control" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required maxlength="255" autocomplete="off" aria-invalid="{{ $errors->has('nama_layanan') ? 'true' : 'false' }}">
						<span class="service-help">Use the name clients will recognize in the service catalogue.</span>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="kategori">Category</label>
						<select name="kategori" id="kategori" class="form-control custom_select" required>
							<option value="">Select a category</option>
							@foreach (['Branding', 'Graphic Design', 'UI/UX Design', 'Illustration', 'Packaging'] as $category)
								<option value="{{ $category }}" @selected(old('kategori', $layanan->kategori) === $category)>{{ $category }}</option>
							@endforeach
						</select>
						<span class="service-help">Category helps keep similar creative offerings together.</span>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="deskripsi">Description</label>
						<textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required aria-describedby="description-count">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
						<span class="service-field-feedback" id="description-count" aria-live="polite">0 characters</span>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="harga_mulai">Starting Price (Rp, optional)</label>
						<input type="number" name="harga_mulai" id="harga_mulai" class="form-control" value="{{ old('harga_mulai', $layanan->harga_mulai) }}" min="0" step="1000" inputmode="numeric" aria-describedby="price-help price-preview">
						<span class="service-help" id="price-help">Leave blank when pricing depends on project scope.</span>
						<span class="price-preview" id="price-preview" aria-live="polite">No starting price set</span>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="status">Availability</label>
						<select name="status" id="status" class="form-control custom_select" required>
							@foreach (['Aktif', 'Nonaktif'] as $status)
								<option value="{{ $status }}" @selected(old('status', $layanan->status) === $status)>{{ $status }}</option>
							@endforeach
						</select>
						<span class="service-help">Inactive services remain in this catalogue but are not currently offered.</span>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<button type="submit" class="btn btn-primary btn-outline btn-lg">Save Changes</button>
						<a href="{{ route('admin.layanan.index') }}" class="btn btn-default btn-lg">Cancel</a>
					</div>
				</div>
			</form>
		</div>
	</div>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const description = document.getElementById('deskripsi');
			const descriptionCount = document.getElementById('description-count');
			const priceInput = document.getElementById('harga_mulai');
			const pricePreview = document.getElementById('price-preview');

			if (description && descriptionCount) {
				const updateDescriptionCount = function () {
					descriptionCount.textContent = description.value.length + ' characters';
				};

				description.addEventListener('input', updateDescriptionCount);
				updateDescriptionCount();
			}

			if (priceInput && pricePreview) {
				const updatePricePreview = function () {
					const price = Number(priceInput.value);
					pricePreview.textContent = priceInput.value === ''
						? 'No starting price set'
						: 'Displayed as Rp ' + new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(price);
				};

				priceInput.addEventListener('input', updatePricePreview);
				updatePricePreview();
			}
		});
	</script>
@endsection
