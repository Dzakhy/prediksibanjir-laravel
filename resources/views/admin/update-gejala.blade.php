@extends('layouts.admin')

@section('title')
    Update Data Gejala
@endsection

@section('content')

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Update Data Gejala</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_gejala') }}">Gejala</a></li>
          <li class="breadcrumb-item active">Update data gejala</li>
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

        <form action="{{ route('admin.update_gejala_act', $data->id_gejala) }}" method="POST">
          <div class="card-body">
            @csrf

            {{-- Kode --}}
          <div class="form-group">
            <label for="kode">Kode Gejala</label>
            <input type="text" name="kode" class="form-control @error('kode') is-invalid @enderror" value="{{ $data->kode }}" required>
            @error('kode') <small class="text-danger">{{ $message }}</small> @enderror
          </div>

            {{-- Kondisi --}}
          <div class="form-group">
            <label for="kondisi">Kondisi</label>
            <input type="text" name="kondisi" class="form-control @error('kondisi') is-invalid @enderror" value="{{ $data->kondisi }}" required>
            @error('kondisi') <small class="text-danger">{{ $message }}</small> @enderror
          </div>
          <div class="form-group">
            <label for="kategori">Kategori</label>
            <select name="kategori" class="form-control">
                <option value="Hujan" {{ $data->kategori == 'Hujan' ? 'selected' : '' }}>Hujan</option>
                <option value="Suhu" {{ $data->kategori == 'Suhu' ? 'selected' : '' }}>Suhu</option>
                <option value="Kelembapan" {{ $data->kategori == 'Kelembapan' ? 'selected' : '' }}>Kelembapan</option>
                <option value="pH tanah" {{ $data->kategori == 'pH tanah' ? 'selected' : '' }}>pH tanah</option>
                <option value="Warna daun" {{ $data->kategori == 'Warna daun' ? 'selected' : '' }}>Warna daun</option>
                <option value="Tepi daun" {{ $data->kategori == 'Tepi daun' ? 'selected' : '' }}>Tepi daun</option>
                <option value="Bercak daun" {{ $data->kategori == 'Bercak daun' ? 'selected' : '' }}>Bercak daun</option>
                <option value="Lubang daun" {{ $data->kategori == 'Lubang daun' ? 'selected' : '' }}>Lubang daun</option>
            </select>
        </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
          </div>

        </form>
      </div>
    </div>
</section>

@endsection
