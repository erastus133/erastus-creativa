@extends('admin.booking.booking')

@section('booking_header_title', 'Edit Client Booking')
@section('booking_header_subtitle', 'Update client details and project status.')
@section('booking_section_title', 'Edit Booking Details')
@section('booking_section_description', 'Update the client and project information below.')

@section('booking_content')
	@if ($errors->any())
		<div class="alert alert-danger">
			<ul>
				@foreach ($errors->all() as $error)
					<li>{{ $error }}</li>
				@endforeach
			</ul>
		</div>
	@endif

	<div class="col-md-8 col-md-offset-2">
		<form action="{{ route('admin.booking.update', $booking) }}" method="POST" id="form-wrap">
			@csrf
			@method('PUT')

			<div class="row form-group">
				<div class="col-md-12">
					<label for="nama">Client Name</label>
					<input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $booking->nama) }}" required maxlength="255">
				</div>
			</div>
			<div class="row form-group">
				<div class="col-md-12">
					<label for="email">Email</label>
					<input type="email" name="email" id="email" class="form-control" value="{{ old('email', $booking->email) }}" required maxlength="255">
				</div>
			</div>
			<div class="row form-group">
				<div class="col-md-12">
					<label for="paket_desain">Design Package</label>
					<select name="paket_desain" id="paket_desain" class="form-control custom_select" required>
						<option value="">Select a package</option>
						@foreach (['Branding', 'Graphic Design', 'UI/UX', 'Illustration', 'Packaging'] as $package)
							<option value="{{ $package }}" @selected(old('paket_desain', $booking->paket_desain) === $package)>{{ $package }}</option>
						@endforeach
					</select>
				</div>
			</div>
			<div class="row form-group">
				<div class="col-md-12">
					<label for="catatan_proyek">Project Notes</label>
					<textarea name="catatan_proyek" id="catatan_proyek" class="form-control" rows="5" required>{{ old('catatan_proyek', $booking->catatan_proyek) }}</textarea>
				</div>
			</div>
			<div class="row form-group">
				<div class="col-md-12">
					<label for="status">Status</label>
					<select name="status" id="status" class="form-control custom_select" required>
						@foreach (['Pending', 'On Progress', 'Completed'] as $status)
							<option value="{{ $status }}" @selected(old('status', $booking->status) === $status)>{{ $status }}</option>
						@endforeach
					</select>
				</div>
			</div>
			<div class="row form-group">
				<div class="col-md-12">
					<button type="submit" class="btn btn-primary btn-outline btn-lg">Save Changes</button>
					<a href="{{ route('admin.booking') }}" class="btn btn-default btn-lg">Cancel</a>
				</div>
			</div>
		</form>
	</div>
@endsection
