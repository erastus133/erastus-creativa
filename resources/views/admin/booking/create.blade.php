@extends('admin.booking.booking')

@section('booking_header_title', 'Add Client Booking')
@section('booking_header_subtitle', 'Enter client details for a new creative project.')
@section('booking_section_title', 'New Client Booking')
@section('booking_section_description', 'Complete the client and project details below.')

@section('booking_content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Data booking belum valid!</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="col-md-8 col-md-offset-2">
        <form action="{{ route('admin.booking.store') }}" method="POST" id="form-wrap">
            @csrf

            <div class="row form-group">
                <div class="col-md-12">
                    <label for="nama">Client Name</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama') }}"
                        required maxlength="255">
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}"
                        required maxlength="255">
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12">
                    <label for="layanan_id">Creative Service</label>
                    <select name="layanan_id" id="layanan_id" class="form-control custom_select" required>
                        <option value="">Select a service</option>
                        @foreach ($layanans as $layanan)
                            <option value="{{ $layanan->id }}" @selected((string) old('layanan_id') === (string) $layanan->id)>
                                {{ $layanan->nama_layanan }}
                            </option>
                        @endforeach
                    </select>
                    @if ($layanans->isEmpty())
                        <p class="text-danger">No active services are available. Add or activate a service before creating a booking.</p>
                    @endif
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12">
                    <label for="catatan_proyek">Project Notes</label>
                    <textarea name="catatan_proyek" id="catatan_proyek" class="form-control" rows="5" required>{{ old('catatan_proyek') }}</textarea>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary btn-outline btn-lg">Add Booking</button>
                    <a href="{{ route('admin.booking') }}" class="btn btn-default btn-lg">Cancel</a>
                </div>
            </div>
        </form>
    </div>
@endsection
