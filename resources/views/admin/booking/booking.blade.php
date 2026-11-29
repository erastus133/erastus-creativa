@extends('layouts.admin.app')

@section('title', 'Bookings — Creativa Studio')

@section('page_styles')
<link rel="stylesheet" href="{{ asset('assets-admin/css/bootstrap-datetimepicker.min.css') }}">
@endsection

@section('content')
<header id="fh5co-header" class="fh5co-cover js-fullheight" role="banner"
            style="background-image: url({{ asset('assets-admin/images/admin.jpg') }});"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="display-t js-fullheight">
                            <div class="display-tc js-fullheight animate-box" data-animate-effect="fadeIn">
                                <h1>@yield('booking_header_title', 'Manage Your Bookings')</h1>
                                <h2>@yield('booking_header_subtitle', 'Track client requests and creative projects at Creativa Studio')</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <div id="fh5co-reservation-form" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading animate-box">
                        <h2>@yield('booking_section_title', 'Incoming Bookings')</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>@yield('booking_section_description', 'Manage client details, selected services, project notes, and booking status.')</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @section('booking_content')
                            <p><a href="{{ route('admin.booking.create') }}" class="btn btn-primary btn-outline">Add Client Booking</a></p>
                            <form action="{{ route('admin.booking') }}" method="GET" class="form-inline" style="margin-bottom: 20px;">
                                <div class="form-group">
                                    <label for="booking-search" class="sr-only">Search bookings</label>
                                    <input type="search" name="search" id="booking-search" class="form-control"
                                        value="{{ request('search') }}" placeholder="Search name, email, or service">
                                </div>
                                <button type="submit" class="btn btn-default">Search</button>
                                @if (request()->filled('search'))
                                    <a href="{{ route('admin.booking') }}" class="btn btn-link">Clear</a>
                                @endif
                            </form>
                            <div class="table-responsive" style="background: #1a1a1a; padding: 25px; border-radius: 8px; border: 1px solid #333;">
                                <table class="table" style="color: #ddd; margin-bottom: 0;">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #ff6b6b; color: #fff;">
                                            <th style="padding: 12px;">No.</th>
                                            <th style="padding: 12px;">Client Name</th>
                                            <th style="padding: 12px;">Email</th>
                                            <th style="padding: 12px;">Selected Service</th>
                                            <th style="padding: 12px;">Project Notes</th>
                                            <th style="padding: 12px;">Status</th>
                                            <th style="padding: 12px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($bookings as $key => $item)
                                            <tr style="border-bottom: 1px solid #2a2a2a;">
                                                <td style="padding: 12px;">{{ $key + 1 }}</td>
                                                <td style="padding: 12px; color: #ff6b6b;"><strong>{{ $item->nama }}</strong></td>
                                                <td style="padding: 12px;">{{ $item->email }}</td>
                                                <td style="padding: 12px;">{{ $item->nama_layanan ?? $item->paket_desain }}</td>
                                                <td style="padding: 12px; max-width: 300px; word-wrap: break-word;">{{ $item->catatan_proyek }}</td>
                                                <td style="padding: 12px;">{{ $item->status }}</td>
                                                <td style="padding: 12px; white-space: nowrap;">
                                                    <a href="{{ route('admin.booking.edit', $item->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                                    <form action="{{ route('admin.booking.destroy', $item->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this booking?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center" style="color: #777; padding: 40px 0; font-style: italic;">There are no client bookings yet.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        @show
                    </div>

                </div>
            </div>
        </div>

        <div id="fh5co-featured-testimony" class="fh5co-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 fh5co-heading animate-box">
                        <h2>Client Stories</h2>
                        <div class="row">
                            <div class="col-md-6">
                                <p>Every project begins with a clear understanding of the client's needs and grows
                                    through open collaboration with the Creativa Studio team.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 animate-box img-to-responsive animate-box" data-animate-effect="fadeInLeft">
                        <img src="images/person_1.jpg" alt="">
                    </div>
                    <div class="col-md-7 animate-box" data-animate-effect="fadeInRight">
                        <blockquote>
                            <p>&ldquo;Open collaboration helps every idea grow into a visual solution that reflects the
                                needs and character of the brand.&rdquo;</p>
                            <p class="author"><cite>&mdash; The Creativa Studio Approach</cite></p>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>



        <div id="fh5co-started" class="fh5co-section animate-box"
            style="background-image: url({{ asset('assets-admin/images/hero_1.jpg') }});"
            data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>Have Another Creative Project?</h2>
                        <p>Explore our branding, graphic design, UI/UX, and illustration services to find the right
                            direction for your next project.</p>
                        <p><a href="{{ route('admin.menu') }}" class="btn btn-primary btn-outline">Explore Our
                                Services</a></p>
                    </div>
                </div>
            </div>
        </div>

        <footer id="fh5co-footer" role="contentinfo" class="fh5co-section">
            <div class="container">
                <div class="row row-pb-md">
                    <div class="col-md-4 fh5co-widget">
                        <h4>Creativa Studio</h4>
                        <p>Creative design and illustration services shaped around each client's ideas and goals.</p>
                    </div>
                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Links</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('dashboard') }}">Home</a></li>
                            <li><a href="{{ route('dashboard') }}#fh5co-about">About Creativa</a></li>
                            <li><a href="{{ route('admin.menu') }}">Services</a></li>
                            <li><a href="{{ route('admin.menu') }}">Portfolio</a></li>
                        </ul>
                    </div>

                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Categories</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('admin.menu') }}">Branding &amp; Identity</a></li>
                            <li><a href="{{ route('admin.menu') }}">Graphic Design</a></li>
                            <li><a href="{{ route('admin.menu') }}">Illustration</a></li>
                            <li><a href="{{ route('admin.menu') }}">UI/UX Design</a></li>
                            <li><a href="{{ route('admin.menu') }}">Packaging Design</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-md-push-1 fh5co-widget">
                        <h4>Creative Services</h4>
                        <ul class="fh5co-footer-links">
                            <li>Branding, graphic design, UI/UX, and illustration.</li>
                            <li><a href="{{ route('admin.menu') }}">Explore our services</a></li>
                            <li><a href="{{ route('admin.booking') }}">Manage bookings</a></li>
                        </ul>
                    </div>

                </div>

                <div class="row copyright">
                    <div class="col-md-12 text-center">
                        <p>
                            <small class="block">&copy; {{ date('Y') }} Creativa Studio. All rights
                                reserved.</small>
                            <small class="block">Creative design and illustration services by Creativa Studio.</small>
                        </p>
                        <p>
                        <ul class="fh5co-social-icons">
                            <li><a href="#"><i class="icon-twitter2"></i></a></li>
                            <li><a href="#"><i class="icon-facebook2"></i></a></li>
                            <li><a href="#"><i class="icon-linkedin2"></i></a></li>
                            <li><a href="#"><i class="icon-dribbble2"></i></a></li>
                        </ul>
                        </p>
                    </div>
                </div>

            </div>
        </footer>
@endsection

@section('page_scripts')
<script src="{{ asset('assets-admin/js/moment.min.js') }}"></script>
<script src="{{ asset('assets-admin/js/bootstrap-datetimepicker.js') }}"></script>
@endsection
