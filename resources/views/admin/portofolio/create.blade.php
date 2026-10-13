@extends('admin.portofolio.portofolio')

@section('portofolio_header_title', 'Add Portfolio Work')
@section('portofolio_header_subtitle', 'Add a finished project to the Creativa Studio gallery.')
@section('portofolio_section_title', 'New Portfolio Work')
@section('portofolio_section_description', 'Enter the project details and upload the main image.')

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
			<form action="{{ route('admin.portofolio.store') }}" method="POST" enctype="multipart/form-data" id="form-wrap" class="portfolio-form">
				@csrf

				<div class="row form-group">
					<div class="col-md-12">
						<label for="judul">Title</label>
						<input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required maxlength="255" autocomplete="off">
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="kategori">Category</label>
						<select name="kategori" id="kategori" class="form-control custom_select" required>
							<option value="">Select a category</option>
							@foreach (\App\Models\Portofolio::KATEGORI as $category)
								<option value="{{ $category }}" @selected(old('kategori') === $category)>{{ $category }}</option>
							@endforeach
						</select>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="deskripsi">Description</label>
						<textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<label for="gambar">Project Image</label>
						<input type="file" name="gambar" id="gambar" class="form-control" accept="image/jpeg,image/png,image/webp" required>
						<span class="portfolio-help">JPG, PNG, or WEBP up to 2 MB.</span>
						<img id="gambar-preview" class="portfolio-preview" alt="Image preview" hidden>
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-6">
						<label for="klien">Client (optional)</label>
						<input type="text" name="klien" id="klien" class="form-control" value="{{ old('klien') }}" maxlength="255" autocomplete="off">
					</div>
					<div class="col-md-6">
						<label for="tahun">Year (optional)</label>
						<input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun') }}" min="2000" max="{{ date('Y') + 1 }}" inputmode="numeric">
					</div>
				</div>
				<div class="row form-group">
					<div class="col-md-12">
						<button type="submit" class="btn btn-primary btn-outline btn-lg">Save Work</button>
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
					if (!file) {
						preview.hidden = true;
						return;
					}
					preview.src = URL.createObjectURL(file);
					preview.hidden = false;
				});
			}
		});
	</script>
@endsection
