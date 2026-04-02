@extends('layouts.admin')

@section('title')
    Tambah Data Gejala
@endsection

@section('content')

<!-- Content Header -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Tambah Data Gejala</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_gejala') }}">Gejala</a></li>
          <li class="breadcrumb-item active">Tambah data gejala</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Gejala</h3>
      </div>

      <form action="{{ route('admin.tambah_gejala_act') }}" enctype="multipart/form-data" method="POST">
        <div class="card-body">
          @csrf

          <div class="form-group">
            <label for="kode">Kode Gejala</label>
            <input
              type="text"
              name="kode"
              class="form-control @error('kode') is-invalid @enderror"
              id="kode"
              placeholder="Kode Gejala ..."
              value="{{ old('kode') }}"
              required
            />
            @error('kode') <label class="text-danger">{{ $message }}</label> @enderror
          </div>
          
          <div class="form-group">
            <label for="kondisi">Kondisi</label>
            <input
              type="text"
              name="kondisi"
              class="form-control @error('kondisi') is-invalid @enderror"
              id="kondisi"
              placeholder="Kondisi ..."
              value="{{ old('kondisi') }}"
              required
            />
            @error('kondisi') <label class="text-danger">{{ $message }}</label> @enderror
          </div>

          <div class="form-group">
            <label for="kategori">Kategori</label>
            <select name="kategori" id="kategori" class="form-control" required>
              <option value="">-- Pilih Kategori --</option>
              <option value="Hujan" {{ old('kategori', $gejala->kategori ?? '') == 'Hujan' ? 'selected' : '' }}>Hujan</option>
              <option value="Suhu" {{ old('kategori', $gejala->kategori ?? '') == 'Suhu' ? 'selected' : '' }}>Suhu</option>
              <option value="Kelembapan" {{ old('kategori', $gejala->kategori ?? '') == 'Kelembapan' ? 'selected' : '' }}>Kelembapan</option>
              <option value="pH tanah" {{ old('kategori', $gejala->kategori ?? '') == 'pH tanah' ? 'selected' : '' }}>pH tanah</option>
              <option value="Warna daun" {{ old('kategori', $gejala->kategori ?? '') == 'Warna daun' ? 'selected' : '' }}>Warna daun</option>
              <option value="Tepi daun" {{ old('kategori', $gejala->kategori ?? '') == 'Tepi daun' ? 'selected' : '' }}>Tepi daun</option>
              <option value="Bercak daun" {{ old('kategori', $gejala->kategori ?? '') == 'Bercak daun' ? 'selected' : '' }}>Bercak daun</option>
              <option value="Lubang daun" {{ old('kategori', $gejala->kategori ?? '') == 'Lubang daun' ? 'selected' : '' }}>Lubang daun</option>
            </select>
          </div>

        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Submit</button>
        </div>
        @if ($errors->any())
          <div class="alert alert-danger">
            <strong>Gagal Menyimpan Data!</strong>
            <ul class="mb-0 mt-1">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif
      </form>
    </div>
  </div>
</section>
@endsection
