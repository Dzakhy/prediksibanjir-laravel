@extends('layouts.admin')

@section('title')
    Tambah Data Petani
@endsection

@section('content')

<!-- Content Header -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Tambah Data Petani</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_petani') }}">Petani</a></li>
          <li class="breadcrumb-item active">Tambah Data Petani</li>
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

      <form action="{{ route('admin.tambah_petani_act') }}" enctype="multipart/form-data" method="POST">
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
              value="{{ old('nama') }}"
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
              value="{{ old('nik') }}"
              oninput="if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
              type="number"
              maxlength="16"
              min="0"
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
              placeholder="628xxxxxxxx"
              value="{{ old('no_wa') }}"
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
                <option value="Mbakon" {{ old('lokasi_lahan') == 'Mbakon' ? 'selected' : '' }}>Mbakon</option>
                <option value="Mbuludan" {{ old('lokasi_lahan') == 'Mbuludan' ? 'selected' : '' }}>Mbuludan</option>
                <option value="Tanggul Kulon" {{ old('lokasi_lahan') == 'Tanggul Kulon' ? 'selected' : '' }}>Tanggul Kulon</option>
            </select>
            @error('lokasi_lahan') <label class="text-danger">{{ $message }}</label> @enderror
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
