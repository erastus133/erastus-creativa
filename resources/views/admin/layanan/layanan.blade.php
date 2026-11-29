@extends('layouts.admin.app')

@section('title', 'Manage Services — Creativa Studio')

@section('page_styles')
<style>
        .service-admin .fh5co-heading h2 {
            color: #fff;
        }

        .service-admin .fh5co-heading p {
            color: rgba(255, 255, 255, 0.76);
        }

        .service-admin .service-summary {
            display: flex;
            flex-wrap: wrap;
            gap: 28px;
            margin: 0 0 24px;
            padding: 0 0 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .service-admin .summary-item {
            display: flex;
            align-items: baseline;
            gap: 8px;
            color: rgba(255, 255, 255, 0.68);
        }

        .service-admin .summary-value {
            color: #fff;
            font-size: 22px;
            font-weight: 600;
        }

        .service-admin .service-toolbar {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) minmax(160px, 220px) minmax(150px, 200px) auto auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 18px;
        }

        .service-admin .service-toolbar .form-group {
            margin: 0 !important;
        }

        .service-admin .service-toolbar label,
        .service-admin .filter-label {
            display: block;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.68);
            font-size: 11px;
        }

        .service-admin .service-toolbar .form-control {
            height: 42px;
            padding: 8px 12px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 400;
        }

        .service-admin .service-toolbar .form-control:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 2px rgba(255, 107, 107, 0.18);
        }

        .service-admin .service-toolbar select option {
            color: #222;
        }

        .service-admin .service-toolbar .btn {
            min-height: 42px;
            padding: 9px 14px;
        }

        .service-admin .service-form .form-control {
            height: 46px;
            padding: 10px 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 400;
        }

        .service-admin .service-form textarea.form-control {
            height: auto;
            min-height: 130px;
        }

        .service-admin .service-form select option {
            color: #222;
        }

        .service-admin .service-help,
        .service-admin .service-field-feedback {
            display: block;
            margin-top: 7px;
            color: rgba(255, 255, 255, 0.62);
            font-size: 13px;
        }

        .service-admin .service-field-feedback {
            text-align: right;
        }

        .service-admin .price-preview {
            min-height: 20px;
            margin-top: 7px;
            color: #78e6a7;
            font-size: 13px;
        }

        .service-admin .service-table tbody tr {
            transition: background-color 160ms ease;
        }

        .service-admin .service-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.045);
        }

        .service-admin .service-status {
            display: inline-block;
            min-width: 76px;
            padding: 5px 9px;
            border-radius: 3px;
            text-align: center;
            font-size: 12px;
        }

        .service-admin .service-status.is-active {
            background: rgba(46, 213, 115, 0.16);
            color: #78e6a7;
        }

        .service-admin .service-status.is-inactive {
            background: rgba(255, 165, 2, 0.16);
            color: #ffd07a;
        }

        .service-admin .service-actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .service-admin .service-actions .btn {
            min-width: 62px;
            padding: 5px 9px;
        }

        .service-admin .service-filter-empty[hidden] {
            display: none;
        }

        .service-admin #service-result-count {
            color: rgba(255, 255, 255, 0.68);
            font-size: 14px;
        }

        @media (max-width: 767px) {
            .service-admin .service-toolbar {
                grid-template-columns: 1fr 1fr;
            }

            .service-admin .service-toolbar .search-field {
                grid-column: 1 / -1;
            }

            .service-admin .service-summary {
                gap: 12px 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .service-admin .service-table tbody tr {
                transition: none;
            }
        }
    </style>
@endsection

@section('content')
<header id="fh5co-header" class="fh5co-cover js-fullheight" role="banner"
            style="background-image: url('{{ asset('assets-admin/images/admin.jpg') }}');" data-stellar-background-ratio="0.5">
            <div class="overlay"></div>
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <div class="display-t js-fullheight">
                            <div class="display-tc js-fullheight animate-box" data-animate-effect="fadeIn">
                                <h1>@yield('layanan_header_title', 'Manage Creative Services')</h1>
                                <h2>@yield('layanan_header_subtitle', 'Design and illustration offerings by Creativa Studio')</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>


        <div id="fh5co-services" class="fh5co-section animate-box service-admin">
            <div class="container">
                <div class="row animate-box">
                    <div class="col-md-8 col-md-offset-2 text-center fh5co-heading">
                        <h2>@yield('layanan_section_title', 'Creativa Studio Services')</h2>
                        <p>@yield('layanan_section_description', 'Manage the services offered by Creativa Studio, including their category, starting price, and availability.')</p>
                    </div>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @section('layanan_content')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="service-summary" aria-label="Service summary">
                                <div class="summary-item"><span class="summary-value">{{ $layanans->count() }}</span> total services</div>
                                <div class="summary-item"><span class="summary-value">{{ $layanans->where('status', 'Aktif')->count() }}</span> active</div>
                                <div class="summary-item"><span class="summary-value">{{ $layanans->where('status', 'Nonaktif')->count() }}</span> inactive</div>
                            </div>

                                            <div class="service-toolbar" role="search" aria-label="Filter services">
                                <div class="form-group search-field">
                                    <label for="service-search">Search services</label>
                                    <input type="search" id="service-search" class="form-control" placeholder="Name, category, or description" autocomplete="off">
                                </div>
                                <div class="form-group">
                                    <label for="service-category-filter">Category</label>
                                    <select id="service-category-filter" class="form-control custom_select">
                                        <option value="">All categories</option>
                                        @foreach ($layanans->pluck('kategori')->unique()->sort() as $category)
                                            <option value="{{ $category }}">{{ $category }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="service-status-filter">Status</label>
                                    <select id="service-status-filter" class="form-control custom_select">
                                        <option value="">All statuses</option>
                                        <option value="Aktif">Active</option>
                                        <option value="Nonaktif">Inactive</option>
                                    </select>
                                </div>
                                <a href="{{ route('admin.layanan.create') }}" class="btn btn-primary btn-outline">Add Service</a>
                                <button type="button" id="service-filter-reset" class="btn btn-default">Reset</button>
                            </div>

                            <p class="filter-label" id="service-result-count" aria-live="polite">Showing {{ $layanans->count() }} services</p>
                            <div class="table-responsive" style="background: #1a1a1a; padding: 25px; border-radius: 8px; border: 1px solid #333;">
                                <table class="table service-table" style="color: #ddd; margin-bottom: 0;">
                                    <thead>
                                        <tr style="border-bottom: 2px solid #ff6b6b; color: #fff;">
                                            <th style="padding: 12px;">No.</th>
                                            <th style="padding: 12px;">Service</th>
                                            <th style="padding: 12px;">Category</th>
                                            <th style="padding: 12px;">Description</th>
                                            <th style="padding: 12px;">Starting Price</th>
                                            <th style="padding: 12px;">Status</th>
                                            <th style="padding: 12px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($layanans as $key => $layanan)
                                            <tr style="border-bottom: 1px solid #2a2a2a;" data-service-row data-name="{{ Str::lower($layanan->nama_layanan) }}" data-category="{{ $layanan->kategori }}" data-description="{{ Str::lower($layanan->deskripsi) }}" data-status="{{ $layanan->status }}">
                                                <td style="padding: 12px;">{{ $key + 1 }}</td>
                                                <td style="padding: 12px; color: #ff6b6b;"><strong>{{ $layanan->nama_layanan }}</strong></td>
                                                <td style="padding: 12px;">{{ $layanan->kategori }}</td>
                                                <td style="padding: 12px; max-width: 300px; word-wrap: break-word;">{{ $layanan->deskripsi }}</td>
                                                <td style="padding: 12px;">{{ $layanan->harga_mulai === null ? 'Contact for pricing' : 'Rp '.number_format((float) $layanan->harga_mulai, 0, ',', '.') }}</td>
                                                <td style="padding: 12px;"><span class="service-status {{ $layanan->status === 'Aktif' ? 'is-active' : 'is-inactive' }}">{{ $layanan->status === 'Aktif' ? 'Active' : 'Inactive' }}</span></td>
                                                <td style="padding: 12px; white-space: nowrap;">
                                                    <div class="service-actions">
                                                    <a href="{{ route('admin.layanan.edit', $layanan) }}" class="btn btn-primary btn-sm" aria-label="Edit {{ $layanan->nama_layanan }}">Edit</a>
                                                    <form action="{{ route('admin.layanan.destroy', $layanan) }}" method="POST" style="display: inline;" onsubmit="return confirm('Delete this service from the catalogue?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" aria-label="Delete {{ $layanan->nama_layanan }}">Delete</button>
                                                    </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center" style="color: #777; padding: 40px 0; font-style: italic;">No services have been added yet.</td>
                                            </tr>
                                        @endforelse
                                        <tr data-service-filter-empty hidden>
                                            <td colspan="7" class="text-center" style="color: #aaa; padding: 28px 12px;">No services match these filters. Adjust your search and try again.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @show

            </div>
        </div>

        <footer id="fh5co-footer" role="contentinfo" class="fh5co-section">
            <div class="container">
                <div class="row row-pb-md">
                    <div class="col-md-4 fh5co-widget">
                        <h4>Creativa Studio</h4>
                        <p>Creative services in branding, graphic design, UI/UX, and illustration.</p>
                    </div>
                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Links</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('dashboard') }}">Home</a></li>
                            <li><a href="{{ route('admin.menu') }}">Portfolio</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Services</a></li>
                            <li><a href="{{ route('admin.about') }}">About</a></li>
                        </ul>
                    </div>

                    <div class="col-md-2 col-md-push-1 fh5co-widget">
                        <h4>Categories</h4>
                        <ul class="fh5co-footer-links">
                            <li><a href="{{ route('admin.layanan.index') }}">Branding &amp; Identity</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Graphic Design</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">UI/UX Design</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Illustration</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Packaging</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-md-push-1 fh5co-widget">
                        <h4>Studio Management</h4>
                        <ul class="fh5co-footer-links">
                            <li>Manage the services offered by Creativa Studio.</li>
                            <li><a href="{{ route('admin.booking') }}">View client bookings</a></li>
                            <li><a href="{{ route('admin.layanan.index') }}">Service catalogue</a></li>
                        </ul>
                    </div>

                </div>

                <div class="row copyright">
                    <div class="col-md-12 text-center">
                        <p>
                                <small class="block">&copy; {{ date('Y') }} Creativa Studio. All rights reserved.</small>
                                <small class="block">Creative services managed by Creativa Studio.</small>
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
<script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('service-search');
            const categoryFilter = document.getElementById('service-category-filter');
            const statusFilter = document.getElementById('service-status-filter');
            const resetButton = document.getElementById('service-filter-reset');
            const resultCount = document.getElementById('service-result-count');
            const emptyResult = document.querySelector('[data-service-filter-empty]');
            const serviceRows = Array.from(document.querySelectorAll('[data-service-row]'));

            if (!searchInput || !categoryFilter || !statusFilter || !resetButton || !resultCount || !emptyResult) {
                return;
            }

            function filterServices() {
                const searchTerm = searchInput.value.trim().toLocaleLowerCase();
                const selectedCategory = categoryFilter.value;
                const selectedStatus = statusFilter.value;
                let visibleCount = 0;

                serviceRows.forEach(function (row) {
                    const searchableText = [row.dataset.name, row.dataset.category, row.dataset.description].join(' ');
                    const matchesSearch = searchableText.includes(searchTerm);
                    const matchesCategory = !selectedCategory || row.dataset.category === selectedCategory;
                    const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
                    const isVisible = matchesSearch && matchesCategory && matchesStatus;

                    row.hidden = !isVisible;
                    visibleCount += isVisible ? 1 : 0;
                });

                emptyResult.hidden = visibleCount !== 0 || serviceRows.length === 0;
                resultCount.textContent = 'Showing ' + visibleCount + ' of ' + serviceRows.length + ' services';
            }

            searchInput.addEventListener('input', filterServices);
            categoryFilter.addEventListener('change', filterServices);
            statusFilter.addEventListener('change', filterServices);
            resetButton.addEventListener('click', function () {
                searchInput.value = '';
                categoryFilter.value = '';
                statusFilter.value = '';
                filterServices();
                searchInput.focus();
            });
        });
    </script>
@endsection
