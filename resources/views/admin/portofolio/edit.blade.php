@extends('admin.portofolio.portofolio')

@section('portofolio_header_title', 'Edit Portfolio Work')
@section('portofolio_header_subtitle', 'Update a project shown in the Creativa Studio gallery.')
@section('portofolio_section_title', 'Edit Portfolio Work')
@section('portofolio_section_description', 'Update the project details. Upload a new image only if you want to replace the current one.')

@section('portofolio_content')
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
			<form action="{{ route('admin.portofolio.update', $portofolio) }}" method="POST" enctype="multipart/form-data" id="form-wrap" class="portfolio-form">
				@csrf
				@method('PUT')

				<div class="row form-group">
					<div class="col-md-12">
						<label for="judul">Title</label>
						<input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $portofolio->judul) }}" required maxlength="255" autocomplete="off">
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="kategori">Category</label>
						<select name="kategori" id="kategori" class="form-control custom_select" required>
							<option value="">Select a category</option>
							@foreach (\App\Models\Portofolio::KATEGORI as $category)
								<option value="{{ $category }}" @selected(old('kategori', $portofolio->kategori) === $category)>{{ $category }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="deskripsi">Description</label>
						<textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $portofolio->deskripsi) }}</textarea>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="gambar">Project Image</label>
						<input type="file" name="gambar" id="gambar" class="form-control" accept="image/jpeg,image/png,image/webp">
						<span class="portfolio-help">Leave empty to keep the current image. JPG, PNG, or WEBP up to 2 MB.</span>
						<img id="gambar-preview" class="portfolio-preview" src="{{ $portofolio->gambar_url }}" alt="{{ $portofolio->judul }}">
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-6">
						<label for="klien">Client (optional)</label>
						<input type="text" name="klien" id="klien" class="form-control" value="{{ old('klien', $portofolio->klien) }}" maxlength="255" autocomplete="off">
					</div>
					<div class="col-md-6">
						<label for="tahun">Year (optional)</label>
						<input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', $portofolio->tahun) }}" min="2000" max="{{ date('Y') + 1 }}" inputmode="numeric">
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<button type="submit" class="btn btn-primary btn-outline btn-lg">Save Changes</button>
						<a href="{{ route('admin.portofolio.index') }}" class="btn btn-default btn-lg">Cancel</a>
					</div>
				</div>
			</form>
		</div>
	</div>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			const input = document.getElementById('gambar');
			const preview = document.getElementById('gambar-preview');

			if (input && preview) {
				input.addEventListener('change', function () {
					const file = input.files[0];
					if (file) {
						preview.src = URL.createObjectURL(file);
					}
				});
			}
		});
	</script>
@endsection
