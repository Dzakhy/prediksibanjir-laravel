@extends('layouts.admin')

@section('title')
    Data Riwayat Prediksi Petani
@endsection

@section('css')
  <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
@endsection

@section('content')


<!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Riwayat Prediksi Petani</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
          <li class="breadcrumb-item active">Data riwayat prediksi</li>
        </ol>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<section class="content">
  <div class="container-fluid">
    {{-- <div class="card card-default color-palette-box"> --}}
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Data riwayat prediksi dari petani di desa</h3>
        </div>
      
        <div class="card-body">
          <div class="table-responsive">
          <table id="example1" class="table table-bordered table-hover table-striped">
          <thead class="text-center">
                <tr>
                    <th>Nama Petani</th>
                    <th>Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status Prediksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($riwayat as $i => $r)
                <tr>
                    <td>{{ $r->petani->nama ?? '-' }}</td>
                    <td>{{ $r->petani->lokasi_lahan ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($r->tanggal_prediksi)->format('d-m-Y H:i') }}</td>
                    <td>
                      <span class="badge bg-info">
                        {{ $r->hasil_kode ?? 'K00' }} - {{ $r->hasil_nama ?? 'Belum Dihitung' }}
                      </span>
                    </td>


                    <td>
                    <form method="POST" action="{{ route('admin.delete_riwayat_prediksi', $r->id) }}" onsubmit="return confirm('Yakin ingin menghapus?')">
                        @csrf
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data prediksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
          </div>
        </div>
      </div>
  </div>
</section>
@endsection

@section('js')

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script> <!-- JQUERY -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- DataTables -->
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js')}}"></script>
    <script src="{{ asset('plugins/jszip/jszip.min.js')}}"></script>
    <script src="{{ asset('plugins/pdfmake/pdfmake.min.js')}}"></script>
    <script src="{{ asset('plugins/pdfmake/vfs_fonts.js')}}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js')}}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js')}}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js')}}"></script>

  <script>
    $(function () {
      $("#example1").DataTable({
        "responsive": false, "lengthChange": false, "autoWidth": false,
        // "buttons": ["excel", "pdf", "print"]
        "buttons": [
          {
            extend: "excel",
            exportOptions: {
                columns: [0, 1, 2, 3]
            }}, 
          {
            extend: "pdf",
            exportOptions: {
                columns: [0, 1, 2, 3]
            }
          }, 
          {
            extend: "print",
            exportOptions: {
                columns: [0, 1, 2, 3]
            }
          }
        ]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });

    @if (session('sukses'))
      $('.toastrDefaultSuccess').ready(function() {
        toastr.success('{{ session("sukses") }}')
      });
    @endif
  </script>
@endsection