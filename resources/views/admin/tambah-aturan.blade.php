@extends('layouts.admin')

@section('title')
    Tambah Aturan Klasifikasi
@endsection

@section('content')

<!-- Content Header -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Tambah Aturan Klasifikasi</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_aturan') }}">Aturan</a></li>
          <li class="breadcrumb-item active">Tambah</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Form Tambah Aturan</h3>
      </div>

      <form action="{{ route('admin.tambah_aturan_act') }}" method="POST">
        @csrf
        <div class="card-body">
        <div class="form-group mb-3">
          <label for="nama_klasifikasi">Nama Klasifikasi</label>
          <select name="nama_klasifikasi" class="form-control @error('nama_klasifikasi') is-invalid @enderror" required>
            <option value="">-- Pilih Klasifikasi --</option>
            @foreach ($klasifikasiList as $k)
              <option value="{{ $k->nama_klasifikasi }}">{{ $k->nama_klasifikasi }}</option>
            @endforeach
          </select>
          @error('nama_klasifikasi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        @if(isset($gejalaList) && $gejalaList->count() > 0)
      <div class="row">
        @for ($i = 0; $i < 6; $i++)
          <div class="col-md-6">
            <div class="form-group mb-4">
              <label for="gejala_{{ $i }}" class="form-label">
                <strong>Gejala {{ $i + 1 }}</strong>
              </label>
              <select name="gejala_ids[]" id="gejala_{{ $i }}"
                      class="form-control select2 @error('gejala_ids.' . $i) is-invalid @enderror">
                <option value="">-- Pilih / Lewati --</option>
                @foreach ($gejalaList as $g)
                  <option value="{{ $g->id_gejala }}"
                    {{ old('gejala_ids.' . $i) == $g->id_gejala ? 'selected' : '' }}>
                    {{ $g->kode }} - {{ $g->kondisi }}
                  </option>
                @endforeach
              </select>
                  @error('gejala_ids.' . $i)
                    <small class="text-danger">{{ $message }}</small>
                  @enderror
                </div>
              </div>
            @endfor
          </div>
        @else
          <div class="alert alert-warning">
            <strong>Data gejala belum tersedia.</strong> Silakan tambahkan data gejala terlebih dahulu.
          </div>
        @endif

        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>

        @if ($errors->any())
        <div class="alert alert-danger mt-3">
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
