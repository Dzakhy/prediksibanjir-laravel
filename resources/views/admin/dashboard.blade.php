@extends('layouts.admin')

@section('title')
  Dashboard Admin
@endsection

@section('css')
    
<link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
@endsection

@section('content')
  <!-- Content Header (Page header) -->
<section class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1>Dashboard Admin</h1>
      </div>
    </div>
  </div><!-- /.container-fluid -->
</section>
<section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-4 col-12">
        <div class="small-box bg-info">
          <div class="inner">
            <h3>{{ $totalPetani }}</h3>
            <p>Total Petani</p>
          </div>
          <div class="icon">
            <i class="ion ion-person"></i>
          </div>
        </div>
      </div>
    
      <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
          <div class="inner">
            <h3>{{ $totalLahan }}</h3>
            <p>Total Dampak Lahan</p>
          </div>
          <div class="icon">
          <i class="fa-sharp fa-solid fa-tractor"></i>
          </div>
        </div>
      </div>
    
      <div class="col-lg-4 col-6">
        <div class="small-box bg-danger">
          <div class="inner">
          <h3>{{ $totalLaporan }}</h3>
            <p>Total Laporan</p>
          </div>
          <div class="icon">
          <i class="far fa-solid fa-clipboard-list"></i>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4">
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">Jumlah Distribusi Gangguan</h3>
              <a href="{{ route('admin.list_riwayat_prediksi') }}">Lihat data</a>
            </div>
          </div>
          <div class="card-body">
            <div class="position-relative mb-4">
              <canvas id="pieGangguanChart" height="300"></canvas>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">Jumlah Lahan Terdampak</h3>
              <a href="{{ route('admin.list_riwayat_prediksi') }}">Lihat data</a>
            </div>
          </div>
          <div class="card-body">
            <canvas id="chartLahanTerdampak" height="300"></canvas>
          </div>
          </div>
        </div>
        <div class="col-lg-4">
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">Jumlah Laporan Per Bulan</h3>
              <a href="{{ route('admin.list_riwayat_prediksi') }}">Lihat data</a>
            </div>
          </div>
          <div class="card-body">
            <canvas id="laporanPerBulanChart" height="300"></canvas>
          </div>
          </div>
        </div>
      </div>
    </div>
</section>

@endsection

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Pie Chart Gangguan
  const pieGangguanData = {
    labels: ['Banjir', 'Kekeringan', 'Penyakit', 'Hama'],
    datasets: [{
      label: 'Jumlah',
      data: [
        {{ $jumlahBanjir }},
        {{ $jumlahKekeringan }},
        {{ $jumlahPenyakit }},
        {{ $jumlahHama }}
      ],
      backgroundColor: [
        'rgba(220,53,69,0.8)',
        'rgba(255,193,7,0.8)',
        'rgba(0,123,255,0.8)',
        'rgba(108,117,125,0.8)'
      ],
      borderColor: [
        'rgba(220,53,69,1)',
        'rgba(255,193,7,1)',
        'rgba(0,123,255,1)',
        'rgba(108,117,125,1)'
      ],
      borderWidth: 1
    }]
  };

  const pieGangguanConfig = {
    type: 'pie',
    data: pieGangguanData,
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'bottom' },
        title: {
          display: true,
          text: 'Distribusi Gangguan Tanaman'
        }
      }
    }
  };

  new Chart(document.getElementById('pieGangguanChart'), pieGangguanConfig);


  // Bar Chart Laporan Per Bulan
  const laporanPerBulanLabels = [
    @foreach ($laporanPerBulan as $bulan => $jumlah)
      '{{ $bulan }}',
    @endforeach
  ];

  const laporanPerBulanData = {
    labels: laporanPerBulanLabels,
    datasets: [{
      label: 'Jumlah Laporan',
      backgroundColor: 'rgba(40, 167, 69, 0.7)',
      borderColor: 'rgba(40, 167, 69, 1)',
      data: [
        @foreach ($laporanPerBulan as $bulan => $jumlah)
          {{ $jumlah }},
        @endforeach
      ]
    }]
  };

  const laporanPerBulanConfig = {
    type: 'bar',
    data: laporanPerBulanData,
    options: {
      responsive: true,
      scales: {
      y: {
        beginAtZero: true,
        ticks: {
          stepSize: 1,
          callback: function(value) {
            return Number.isInteger(value) ? value : null;
          }
        }
      }
      },
      plugins: {
        title: {
          display: true,
          text: 'Jumlah Laporan Petani per Bulan'
        }
      }
    }
  };
  
  new Chart(document.getElementById('laporanPerBulanChart'), laporanPerBulanConfig);
  
  //bar lahan
  const ctxLahan = document.getElementById('chartLahanTerdampak').getContext('2d');

  const dataLahanTerdampak = {
    labels: [
      @foreach($lahanTerdampak as $lahan => $jumlah)
        '{{ $lahan }}',
      @endforeach
    ],
    datasets: [{
      label: 'Jumlah Laporan',
      data: [
        @foreach($lahanTerdampak as $lahan => $jumlah)
          {{ $jumlah }},
        @endforeach
      ],
      backgroundColor: 'rgba(0, 123, 255, 0.7)',
      borderColor: 'rgba(0, 123, 255, 1)',
      borderWidth: 1
    }]
  };

  const configLahanTerdampak = {
    type: 'bar',
    data: dataLahanTerdampak,
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true
        }
      },
      plugins: {
        title: {
          display: true,
          text: 'Jumlah Gangguan per Lokasi Lahan'
        },
        legend: {
          display: false
        }
      }
    }
  };

  new Chart(ctxLahan, configLahanTerdampak);
</script>
@endsection


