@extends('layouts.front')
@section('title','Infografik Petani')
@section('css')
  {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous"> --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.2/Chart.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@0.7.0"></script>
@endsection
@section('content')


  <!-- ===============================================-->
  <!--    Main Content-->
  <!-- ===============================================-->
  <main class="main" id="top">
    <nav class="navbar navbar-expand-lg navbar-light fixed-top py-3" data-navbar-on-scroll="data-navbar-on-scroll">
      <div class="container">
        <a class="navbar-brand d-flex flex-column align-items-start fw-bold fs-2" href="{{ url('/') }}">
            <div class="d-flex align-items-center">
            <img class="d-inline-block me-3" src="{{ asset('asset/img/logokudus.png') }}" alt="" style="height: 41px;" />
            <div style="line-height: 1; margin-top: -2px;">
              <div style="margin-bottom: 0;">Prediksi Hama dan Bencana</div>
              <small style="font-size: 14px; color: #6c757d;">Desa Ngemplak Undaan Kudus</small>
            </div>
            </div>
        </a>
        <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse border-top border-lg-0 mt-4 mt-lg-0" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto pt-2 pt-lg-0">
            <li class="nav-item"><a class="nav-link" aria-current="page" href="{{ route('index') }}#">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#tentang">Tentang Prediksi</a></li>
            <li class="nav-item"><a class="nav-link fw-bold active" href="{{ route('infografik_petani') }}">Info Grafik</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#tka">Gejala Tanaman</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#artikel">Cek Prediksi</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#galeri">Galeri</a></li>
          @guest
            <li class="nav-item"><a class="nav-link" href="{{route('login')}}">Masuk</a></li>
          @else
            <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Dashboard</a></li>
          @endguest
          </ul>
        </div>
      </div>
    </nav>
    <section class="content">
      <div class="container-fluid">
        <div class="row text-center justify-content-center">
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                <h4 class="card-title">Jumlah Distribusi Gangguan</h4>
                <h4>{{ $totalGangguan }}</h4>
                </div>
                <div class="card-body">
                  <div class="position-relative mb-4">
                    <canvas id="pieGangguanChart" height="300"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                <h4 class="card-title">Jumlah Lahan Terdampak</h4>
                <h4>{{ $totalLahan }}</h4>
                </div>
                <div class="card-body">
                  <div class="position-relative mb-4">
                    <canvas id="chartLahanTerdampak" height="300"></canvas>
                  </div>
              </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-header border-0">
                <div class="d-flex justify-content-between">
                <h4 class="card-title">Jumlah Laporan Per Bulan</h4>
                <h4>{{ $totalLaporan }}</h4>
                </div>
                <div class="card-body">
                <canvas id="laporanPerBulanChart" height="300"></canvas>
                </div>
              </div>
              </div>
            </div>
        </div>
      </div>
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
