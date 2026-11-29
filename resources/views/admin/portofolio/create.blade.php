@extends('admin.portofolio.portofolio')

@section('portofolio_header_title', 'Add Portfolio Work')
@section('portofolio_header_subtitle', 'Add a new project to the portfolio gallery.')
@section('portofolio_section_title', 'Add Portfolio Work')

@section('portofolio_content')
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <form action="{{ route('admin.portofolio.store') }}" method="POST" enctype="multipart/form-data" id="form-wrap">
                @csrf
                <div class="form-group">
                    <label for="judul">Judul Portofolio</label>
                    <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}"
                        required maxlength="255">
                </div>
                <div class="form-group">
                    <label for="kategori">Kategori</label>
                    <select name="kategori" id="kategori" class="form-control custom_select" required>
                        <option value="">Pilih kategori</option>
                        @foreach (\App\Models\Portofolio::KATEGORI as $kategori)
                            <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="layanan_id">Layanan</label>
                    <select name="layanan_id" id="layanan_id" class="form-control custom_select" required>
                        <option value="">Pilih layanan</option>
                        @foreach ($layanans as $layanan)
                            <option value="{{ $layanan->id }}" @selected((string) old('layanan_id') === (string) $layanan->id)>
                                {{ $layanan->nama_layanan }}{{ $layanan->status === 'Aktif' ? '' : ' (Nonaktif)' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="klien">Nama Klien</label>
                    <input type="text" name="klien" id="klien" class="form-control" value="{{ old('klien') }}"
                        maxlength="255">
                </div>
                <div class="form-group">
                    <label for="tahun">Tahun</label>
                    <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun') }}"
                        min="1990" max="{{ date('Y') }}">
                </div>
                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
                </div>
                <div class="form-group">
                    <label for="gambar">Gambar Portofolio</label>
                    <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp"
                        required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-outline btn-lg">Simpan</button>
                    <a href="{{ route('admin.portofolio.index') }}" class="btn btn-default btn-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
