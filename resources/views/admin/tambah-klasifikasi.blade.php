@extends('layouts.admin')

@section('title')
    Tambah Data Klasifikasi
@endsection

@section('content')

<!-- Content Header -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Tambah Data Klasifikasi</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ route('admin.list_klasifikasi') }}">Klasifikasi</a></li>
          <li class="breadcrumb-item active">Tambah Data Klasifikasi</li>
        </ol>
      </div>
    </div>
  </div>
</section>

<section class="content">
  <div class="container-fluid">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Klasifikasi </h3>
      </div>

      <form action="{{ route('admin.tambah_klasifikasi_act') }}" enctype="multipart/form-data" method="POST">
        <div class="card-body">
          @csrf
    <div class="form-group">
      <label>ID Klasifikasi</label>
      <input type="text" name="id_klasifikasi" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Nama Klasifikasi</label>
      <input type="text" name="nama_klasifikasi" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Deskripsi</label>
      <textarea name="deskripsi" class="form-control"></textarea>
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
