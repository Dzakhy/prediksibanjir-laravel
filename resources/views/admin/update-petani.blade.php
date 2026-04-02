@extends('layouts.admin')

@section('title')
    Update Data Petani
@endsection

@section('content')

<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Update Data Petani</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_petani') }}">Petani</a></li>
          <li class="breadcrumb-item active">Update Data Petani</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Petani</h3>
        </div>

        <form action="{{ route('admin.update_petani_act', $data->id_petani) }}" method="POST">
          <div class="card-body">
            @csrf

            <div class="form-group">
              <label for="nama">Nama Petani</label>
              <input
                type="text"
                name="nama"
                class="form-control @error('nama') is-invalid @enderror"
                id="nama"
                placeholder="Nama Petani ..."
                value="{{ $data->nama }}"
                required
              />
              @error('nama') <label class="text-danger">{{ $message }}</label> @enderror
            </div>

            <div class="form-group">
              <label for="nik">NIK</label>
              <input
                name="nik"
                class="form-control @error('nik') is-invalid @enderror"
                id="nik"
                placeholder="NIK Petani ..."
                type="number"
                maxlength="16"
                value="{{ $data->nik }}"
                required
              />
              @error('nik') <label class="text-danger">{{ $message }}</label> @enderror
            </div>

            <div class="form-group">
              <label for="no_wa">No WhatsApp</label>
              <input
                name="no_wa"
                class="form-control @error('no_wa') is-invalid @enderror"
                id="no_wa"
                placeholder="No WhatsApp ..."
                value="{{ $data->no_wa }}"
                type="tel"
                pattern="628[0-9]{8,11}"
                maxlength="13"
                required
              />
              @error('no_wa') <label class="text-danger">{{ $message }}</label> @enderror
            </div>

            <div class="form-group">
              <label for="lokasi_lahan">Lokasi Lahan</label>
              <select
                  name="lokasi_lahan"
                  id="lokasi_lahan"
                  class="form-control @error('lokasi_lahan') is-invalid @enderror"
                  required
              >
                  <option value="">-- Pilih Kategori --</option>
                  <option value="Mbakon" {{ $data->lokasi_lahan == 'Mbakon' ? 'selected' : '' }}>Mbakon</option>
                  <option value="Mbuludan" {{ $data->lokasi_lahan == 'Mbuludan' ? 'selected' : '' }}>Mbuludan</option>
                  <option value="Tanggul Kulon" {{ $data->lokasi_lahan == 'Tanggul Kulon' ? 'selected' : '' }}>Tanggul Kulon</option>
              </select>
              @error('lokasi_lahan') 
                <label class="text-danger">{{ $message }}</label> 
              @enderror
            </div>

          </div>
          <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
          </div>

        </form>
      </div>
    </div>
</section>

@endsection
