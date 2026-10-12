@extends('admin.layanan.layanan')

@section('layanan_header_title', 'Edit Creative Service')
@section('layanan_header_subtitle', 'Update the service information in the Creativa Studio catalogue.')
@section('layanan_section_title', 'Edit Service Details')
@section('layanan_section_description', 'Update the service details and availability.')

@section('layanan_content')
	@if ($errors->any())
		<div class="alert alert-danger">
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<div class="row">
		<div class="col-md-8 col-md-offset-2">
			<form action="{{ route('admin.layanan.update', $layanan) }}" method="POST" id="form-wrap">
				@csrf
				@method('PUT')

				<div class="row form-group">
					<div class="col-md-12">
						<label for="nama_layanan">Service Name</label>
						<input type="text" name="nama_layanan" id="nama_layanan" class="form-control" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required maxlength="255">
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
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="deskripsi">Description</label>
						<textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="harga_mulai">Starting Price (Rp, optional)</label>
						<input type="number" name="harga_mulai" id="harga_mulai" class="form-control" value="{{ old('harga_mulai', $layanan->harga_mulai) }}" min="0" step="1000">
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
@endsection
