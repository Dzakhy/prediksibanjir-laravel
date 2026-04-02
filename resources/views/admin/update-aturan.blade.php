@extends('layouts.admin')

@section('title')
    Update Aturan Klasifikasi
@endsection

@section('content')

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Update Aturan Klasifikasi</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_aturan') }}">Aturan klasifikasi</a></li>
          <li class="breadcrumb-item active">Update Aturan Klasifikasi</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Aturan</h3>
        </div>

        <form action="{{ route('admin.update_aturan_act', $aturan->id_aturan) }}" method="POST">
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
              @error('nama_klasifikasi')
                  <small class="text-danger">{{ $message }}</small>
              @enderror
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
                {{ isset($aturanGejalaIds[$i]) && $aturanGejalaIds[$i] == $g->id_gejala ? 'selected' : '' }}>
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
@endif


          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
          </div>

        </form>
      </div>
    </div>
</section>

@endsection
