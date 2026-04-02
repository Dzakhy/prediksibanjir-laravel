@extends('layouts.front')
@section('title','Cek Prediksi')
@section('css')
@endsection

@section('content')
<main class="main" id="top">
  <!-- Navbar -->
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
      <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse mt-4 mt-lg-0" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto pt-2 pt-lg-0">
          <li class="nav-item"><a class="nav-link" href="{{ route('index') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('infografik_balita') }}">Info Grafik</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#tka">Gejala Tanaman</a></li>
          <li class="nav-item"><a class="nav-link fw-bold active" href="{{ route('formPrediksi') }}">Cek Prediksi</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('index') }}#galeri">Galeri</a></li>
          @guest
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
          @else
            <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Dashboard</a></li>
          @endguest
        </ul>
      </div>
    </div>
  </nav>

  <!-- Form Prediksi -->
  <section class="py-8 mt-5 pt-5">
    <div class="container">
      <div class="row justify-content-center text-center mb-4">
        <div class="col-lg-8">
          <h2 class="fw-bold">Form Cek Prediksi Tanaman</h2>
          <hr class="mx-auto text-dark" style="height:2px;width:50px"/>
        </div>
      </div>

      <div class="row justify-content-center">
        <div class="col-md-10">
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <form method="POST" action="{{ route('submitPrediksi') }}">
            @csrf
            <div class="row g-3">
              <!-- Nama Petani -->
              <div class="col-md-6">
                <label for="nama_petani" class="form-label">Nama Petani</label>
                <input list="daftar_petani" name="nama_petani" id="nama_petani" class="form-control" required>
                <datalist id="daftar_petani">
                  @foreach($petani as $p)
                    <option value="{{ $p->nama }}">
                  @endforeach
                </datalist>
              </div>

              <!-- Lokasi Lahan -->
              <div class="col-md-6">
                <label for="lokasi_lahan" class="form-label">Lokasi Lahan</label>
                <input type="text" name="lokasi_lahan" id="lokasi_lahan" class="form-control" readonly>
              </div>

              <!-- Gejala -->
              <div class="row g-3">
                @foreach ([
                    'Curah Hujan' => 'curah_hujan',
                    'Suhu' => 'suhu',
                    'Kelembapan' => 'kelembapan',
                    'pH Tanah' => 'ph_tanah',
                    'Warna Daun' => 'warna_daun',
                    'Tepi Daun' => 'tepi_daun',
                    'Bercak Daun' => 'bercak_daun',
                    'Lubang Daun' => 'lubang_daun'
                ] as $kategori => $inputName)
                  <div class="col-md-6">
                    <label for="{{ $inputName }}" class="form-label">{{ $kategori }}</label>
                    <select name="{{ $inputName }}" class="form-select">
                      <option value="">-- Pilih --</option>
                      @if(isset($gejalaByKategori[$kategori]))
                        @foreach($gejalaByKategori[$kategori] as $g)
                          <option value="{{ $g->id_gejala }}">{{ $g->kode }} - {{ $g->kondisi }}</option>
                        @endforeach
                      @endif
                    </select>
                  </div>
                @endforeach
              </div>

              <!-- Tombol Submit -->
              <div class="col-12 text-center mt-4">
                <button type="submit" class="btn btn-primary rounded-pill px-5">Prediksi</button>
              </div>
            </div>
          </form>

          <!-- Hasil Prediksi -->
          @if(isset($hasil))
          <div class="alert alert-success text-start mt-5">
            <h5 class="text-center">Hasil Prediksi</h5>
            <hr>
            <p><strong>Nama Petani:</strong> {{ $hasil->nama_petani }}</p>
            <p><strong>Lokasi Lahan:</strong> {{ $hasil->lokasi_lahan }}</p>
            <p><strong>Gejala Terpilih:</strong> {{ $hasil_deskripsi }}</p>
            <p><strong>Hasil Klasifikasi:</strong>
              <span class="badge bg-info">{{ $hasil->hasil_nama }}</span>
            </p>
          </div>
          @endif

        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <section class="py-6 pt-6 bg-primary-gradient">
    <div class="container text-center">
      <p class="text-white mb-0">&copy; {{ date('Y') }} | Institut Teknologi Telkom Purwokerto</p>
    </div>
  </section>
</main>
@endsection

@section('js')
<script>
  const petaniData = @json($petani);

  document.getElementById('nama_petani').addEventListener('input', function () {
    const namaInput = this.value.toLowerCase();
    const lokasiInput = document.getElementById('lokasi_lahan');

    const match = petaniData.find(p => p.nama.toLowerCase() === namaInput);
    lokasiInput.value = match ? match.lokasi_lahan : '';
  });
</script>
@endsection
