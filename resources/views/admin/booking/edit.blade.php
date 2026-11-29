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
		<form action="{{ route('admin.booking.update', $booking->id) }}" method="POST" id="form-wrap">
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
					<label for="layanan_id">Creative Service</label>
					@if ($booking->layanan_id === null)
						<p>This older booking is not linked to a service yet. Current package: {{ $booking->paket_desain }}.</p>
					@endif
					<select name="layanan_id" id="layanan_id" class="form-control custom_select" required>
						<option value="">Select a service</option>
						@foreach ($layanans as $layanan)
							<option value="{{ $layanan->id }}" @selected((string) old('layanan_id', $booking->layanan_id) === (string) $layanan->id)>
								{{ $layanan->nama_layanan }}
							</option>
						@endforeach
					</select>
					@if ($layanans->isEmpty())
						<p class="text-danger">No active services are available. Activate a service before updating this booking.</p>
					@endif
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
