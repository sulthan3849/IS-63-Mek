@extends('layout.master')
@section('title')
    Edit Data Jurusan
@endsection

@section('judul')
    Edit Data Jurusan
@endsection

@section('konten')
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Form Edit Jurusan</h6>
        </div>
        <div class="card-body">
            <form method="POST" action="/jurusan/{{ $jurusan->id }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="kode_jurusan" class="form-label">Kode Jurusan</label>
                    <input type="text" name="kode_jurusan" class="form-control @error('kode_jurusan') is-invalid @enderror" id="kode_jurusan" value="{{ $jurusan->kode_jurusan }}">
                    @error('kode_jurusan')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="nama_jurusan" class="form-label">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror" id="nama_jurusan" value="{{ $jurusan->nama_jurusan }}">
                    @error('nama_jurusan')
                        <div class="alert alert-danger mt-2">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="/jurusan" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
