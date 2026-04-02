@extends('layouts.front')
@section('title','Prediksi Hama dan Bencana')
@section('css')
<style>
.card
{
    margin-bottom: 25px;
}
.card-img-top 
{
    width: 100%;
    height: 300px;
    object-fit: cover;
}

.card-img-top-bottom
{
  border-bottom-left-radius: calc(0.625rem - 2px);
  border-bottom-right-radius: calc(0.625rem - 2px);
}
</style>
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
              <li class="nav-item"><a class="nav-link fw-bold active" aria-current="page" href="#">Home</a></li>
              <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Prediksi</a></li>
              <li class="nav-item"><a class="nav-link" href="{{ route('infografik_petani') }}">Info Grafik</a></li>
              <li class="nav-item"><a class="nav-link" href="#tka">Gejala Tanaman</a></li>
              <li class="nav-item"><a class="nav-link" href="#artikel">Cek Prediksi</a></li>
              <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
            @guest
              <li class="nav-item"><a class="nav-link" href="{{route('login')}}">Masuk</a></li>
            @else
              <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Dashboard</a></li>
            @endguest
            </ul>
          </div>
        </div>
      </nav>
      <section class="pt-0 pb-8">
        <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/dot.png')}});background-position:left;background-size:auto;margin-top:-105px;">
        </div>

        <!--/.bg-holder-->

        <div class="container position-relative">
          <div class="row align-items-center">
            <div class="col-md-5 col-lg-6 order-md-1 pt-8">
              <img class="img-fluid" src="{{asset('asset/img/illustrations/petani.png')}}" alt="" />
            </div>
            <div class="col-md-7 col-lg-6 text-center text-md-start pt-5 pt-md-9">
			        <p class="mt-3 mb-4 fs-1">Selamat datang di website</p>
              <h1 class="mb-4 display-3 fw-bold">Prediksi Hama dan Bencana</h1>
			        <p class="mt-3 mb-4 fs-1">Desa Ngemplak, Undaan Kudus</p>
			        <a class="btn btn-lg btn-primary rounded-pill hover-top" href="#tentang" role="button">Eksplor</a>
            </div>
          </div>
        </div>
      </section>
      <section class="py-5" id="tentang">
        <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/dot-2.png')}});background-position:center right;background-size:auto;margin-left:-180px;margin-top:20px;">
        </div>
        <!--/.bg-holder-->

        <div class="container-lg">
          <div class="row justify-content-center">
            <div class="col-auto text-center">
              <h2 class="fw-bold">Tentang Prediki Hama dan Bencana</h2>
              <hr class="w-25 mx-auto text-dark" style="height:2px;" />
            </div>
          </div>
          <div class="row justify-content-center">
            <div class="pb-3"></div>
            <div class="col-sm-10 col-xl-10 text-center">
            <p align="justify">
              Serangan hama dan penyakit merupakan salah satu ancaman utama dalam budidaya tanaman padi di Indonesia. Beberapa jenis hama seperti wereng coklat, penggerek batang, dan tikus sawah sering muncul terutama menjelang masa panen. Begitu pula dengan penyakit tanaman seperti blast, bercak daun, atau hawar pelepah, yang umumnya disebabkan oleh perubahan cuaca ekstrem dan kelembapan tinggi. Prediksi dini terhadap gejala-gejala tersebut sangat penting agar petani dapat melakukan tindakan preventif seperti penyemprotan pestisida, penyesuaian pola tanam, dan pengawasan kondisi lahan secara berkala.
            </p>
            <p align="justify">
              Selain gangguan biologis, petani juga menghadapi risiko bencana alam seperti banjir dan kekeringan. Ketidakteraturan curah hujan dan distribusi air irigasi seringkali memicu genangan atau kekurangan air di lahan pertanian, terutama di daerah rawan seperti Desa Ngemplak. Sistem prediksi bencana berbasis data lingkungan seperti suhu, curah hujan, kelembapan, dan pH tanah dapat membantu petani mempersiapkan langkah mitigasi. Integrasi sistem dengan notifikasi cepat melalui WhatsApp memungkinkan peringatan langsung diterima oleh petani, sehingga meningkatkan kewaspadaan dan efisiensi dalam pengelolaan lahan.
            </p>
            </div>
          </div>
		</section>

      <section class="py-5" id="tka">
        <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/dot-2.png')}});background-position:center right;background-size:auto;margin-left:-180px;margin-top:20px;">
        </div>
        <!--/.bg-holder-->

        <div class="container-lg">
          <div class="row justify-content-center">
            <div class="col-auto text-center">
              <h2 class="fw-bold">Gejala Tanaman Padi dan Ancaman Bencana Banjir</h2>
              <hr class="w-25 mx-auto text-dark" style="height:2px;" />
            </div>
          </div>
          <div class="row justify-content-start">
            <div class="pb-3"></div>
            <div class="col-12">

          <p><strong style="font-size: 1.2em"> Mengenal perkembangan pertanian padi  </strong></p>
          <p>Pertanian padi merupakan tulang punggung pangan masyarakat Indonesia, terutama di wilayah pedesaan yang menggantungkan hidupnya pada siklus tanam dan panen. Di desa-desa seperti Ngemplak, para petani telah terbiasa menghadapi medan dan cuaca yang tak menentu. Namun, satu hal yang menjadi momok utama adalah munculnya gejala kerusakan pada tanaman akibat serangan hama dan penyakit, serta ancaman banjir yang datang secara musiman.</p>
          <p><strong style="font-size: 1.2em">Persiapan dan pengolahan tanah</strong></p>
          <p> Sebelum padi ditanam, lahan sawah harus melalui proses pengolahan yang intensif. Ini dimulai dengan pembajakan menggunakan traktor atau bajak tradisional, yang berfungsi untuk menggemburkan tanah, mempercepat pelapukan sisa tanaman sebelumnya, dan memudahkan akar tanaman baru berkembang. Setelah itu dilakukan perataan permukaan sawah agar distribusi air irigasi merata. Dalam kondisi normal, air diatur masuk melalui pintu-pintu irigasi manual atau otomatis, tergantung fasilitas yang tersedia. Sayangnya, distribusi air ini bisa terganggu jika curah hujan ekstrem tiba-tiba datang, mengakibatkan genangan yang tak tertahan. </p>
				
        <div class="collapse" id="collapseExample">

          <p><strong style="font-size: 1.2em">Tahapan dan waktu proses penanaman padi di lahan sawah</strong></p>
          <p>
            <p>Proses penanaman padi di lahan sawah secara umum memerlukan waktu antara 3 hingga 4 bulan, tergantung pada jenis varietas padi, kondisi cuaca, serta pola tanam petani di suatu daerah. Di Indonesia, petani biasanya mengikuti sistem tanam dua atau tiga kali dalam setahun (IP200 atau IP300), namun di wilayah seperti Desa Ngemplak yang rawan banjir dan kekeringan, pola tanam dua kali setahun lebih umum diterapkan.</p>
          <ol>
            <li>
              Pengolahan lahan (7-14 Hari)
              <br>
              Dimulai dengan pembersihan gulma, pembajakan, dan perataan lahan. Ini dilakukan selama 1 hingga 2 minggu sebelum tanam. Tanah yang gembur dan rata sangat penting agar air irigasi tersebar merata dan akar tanaman tumbuh optimal.
              <br>
            </li>
            <li>
              Penyemaian benih (20-25 Hari)
              <br>
              Benih padi direndam dan disemai di lahan khusus (pesemaian). Selama masa ini, benih mulai tumbuh menjadi bibit yang siap dipindah tanam (transplantasi). Perawatan intensif dilakukan untuk memastikan bibit bebas dari hama dan penyakit sejak awal.
              <br>
            </li>
            <li>
              Penanaman / transplantasi (1-2 Hari)
              <br>
              Bibit berusia sekitar 20-25 hari dipindahkan ke lahan sawah utama. Proses ini dilakukan secara manual atau dengan alat bantu tanam, dan biasanya membutuhkan bantuan beberapa orang dalam satu kelompok tani.
              <br>
            </li>
            <li>
              Pemeliharaan tanaman (60-80 Hari)
              <br>
              Inilah masa kritis. Petani harus memantau air, memupuk, dan mengendalikan hama atau penyakit. Pada minggu ke-3 hingga ke-6, gejala gangguan seperti kekuningan daun, bercak, atau batang layu mulai muncul jika ada serangan. Pencegahan dan pengobatan harus segera dilakukan agar tanaman tidak rusak total.
              <br>
            </li>
            <li>
              Masa panen (7-10 Hari)
              <br>
              Panen dilakukan saat bulir padi sudah menguning 90% dan kadar air dalam gabah mulai turun. Panen bisa dilakukan dengan sabit manual atau mesin combine harvester. Jika banjir datang sebelum masa ini, potensi gagal panen sangat tinggi karena bulir tidak sempat berkembang maksimal.
              <br>
            </li>
            <li>
              Pengeringan dan penjualan (7-14 Hari)
              <br>
              Setelah panen, gabah dikeringkan selama beberapa hari tergantung cuaca. Setelah kering, hasil dijual ke tengkulak, koperasi, atau langsung ke pasar. Harga bisa turun drastis jika kualitas menurun akibat banjir, jamur, atau kadar air tinggi.
              <br>
            </li>

          </ol>
          <p>Desa Ngemplak, Undaan Kudus sendiri memiliki luas lahan pertanian 418 hektar dengan produksi 27.889 kuintal ditahun 2023.</p>
        </div>
          </div>
        </div>
          <div class="row justify-content-center">
            <div class="col text-center">
              <button type="button" class="btn btn-lg btn-outline-primary rounded-pill z-index-2 hover-top buka" data-bs-toggle="collapse" data-bs-target="#collapseExample" aria-expanded="false" aria-controls="collapseExample">
                Baca Selanjutnya
              </button>
              <a href="#tka" class="btn btn-lg btn-outline-primary rounded-pill z-index-2 hover-top tutup" style="display: none;">
                Tutup
              </a>
            </div>
          </div>
		</section>

      <section id="artikel" class="py-5">

      
        <div class="container-lg">


          <div class="row flex-center">
          <div class="col-auto text-center">
    <h2 class="fw-bold">Cek Prediksi</h2>
    <hr class="mx-auto text-dark" style="height:2px;width:50px" />
    
    <!-- Tombol Biru -->
    <a href="{{ route('formPrediksi') }}" class="btn btn-primary btn-lg mt-3 rounded-pill px-4">
      Mulai Cek Prediksi</a>
              </div>
            </div>
          </form>
        </div>
      </section>

      
      <section id="galeri" class="py-5">
        {{-- <div class="row flex-center">
          <div class="col-auto text-center">
            <h2 class="fw-bold">Galeri</h2>
            <hr class="mx-auto text-dark" style="height:2px;width:50px" />
            <p>Tidak ada foto</p>
          </div>
        </div> --}}
        
        <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/article-bg.png')}});background-position:right center;background-size:auto;">
        </div>
        <!--/.bg-holder-->

        <div class="container-lg">
          <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/dot-2.png')}});background-position:left top;background-size:initial;margin-top:120px;margin-left:-35px;">
          </div>
          <!--/.bg-holder-->

          <div class="row flex-center">
            <div class="col-auto text-center">
              <h2 class="fw-bold">Galeri</h2>
              <hr class="mx-auto text-dark" style="height:2px;width:50px" />
            </div>
          </div>

          <div class="row h-100 justify-content-center pt-6">

            @if(count($galeri) > 0)
            @foreach($galeri as $g)
            <div class="col-12 col-sm-9 col-md-4 ">
              <a href="{{asset('galeri')}}/{{ $g->image }}" target="_BLANK">
                <div class="card rounded-3 shadow"><img class="card-img-top card-img-top-bottom" src="{{asset('galeri')}}/{{ $g->image }}" alt="{{ $g->judul }}" width="100%" loading="lazy"/>
                </div>
              </a>
            </div>
            @endforeach
            @else
            <h4 class="text-center">Tidak ada foto</h4>
            @endif        

          </div>

          {{-- <div class="row pt-6" data-masonry='{"percentPosition": true }'>
            <div class="col-sm-6 col-lg-4 mb-4">
              <a target="_BLANK" href="https://images.unsplash.com/photo-1493612276216-ee3925520721?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MXx8cmFuZG9tfGVufDB8fDB8fA%3D%3D&w=1000&q=80">
                <div class="card rounded-3 shadow">
                  <img class="card-img" src="https://images.unsplash.com/photo-1493612276216-ee3925520721?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxzZWFyY2h8MXx8cmFuZG9tfGVufDB8fDB8fA%3D%3D&w=1000&q=80" alt="">
                </div>
              </a>
            </div>
          </div> --}}
        </div>
      </section>
      <section class="py-6 pt-4 bg-primary-gradient">
        <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/dot.png')}});background-position:left bottom;background-size:auto;filter:contrast(1.5);">
        </div>
        <!--/.bg-holder-->

        <div class="bg-holder" style="background-image:url({{asset('asset/img/illustrations/dot-2.png')}});background-position:right top;background-size:auto;margin-top:-75px;">
        </div>
        <!--/.bg-holder-->

        {{-- <div class="container">
          <div class="row">
            <div class="col-12 col-lg-4 order-0 order-sm-0 pe-6"><a class="text-decoration-none" href="#"><img class="img-fluid me-2" src="{{asset('asset/img/icons/footer-logo.png')}}" alt="" /><span class="fw-bold fs-1 text-light">E-Posyandu</span></a>
              <p class="mt-3 text-white">Posyandu provides progressive, and affordable healthcare, accessible on mobile and online for everyone</p>
            </div>
            <div class="col-4 col-md-4 col-lg mb-3 order-2 order-sm-1">
              <h6 class="lh-lg fw-bold text-light">Kontak</h6>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><span class="text-light fs--1 text-decoration-none">Tel: (021)3892749823</span></li>
                <li class="lh-lg"><span class="text-light fs--1 text-decoration-none">WhatsApp: (0821)3989743</span></li>
              </ul>
            </div>
            <div class="col-4 col-md-4 col-lg mb-3 order-2 order-sm-1">
              <h6 class="lh-lg fw-bold text-light">Alamat</h6>
              <ul class="list-unstyled mb-md-4 mb-lg-0">
                <li class="lh-lg"><span class="text-light fs--1 text-decoration-none">Lorem ipsum dolor sit amet consectetur adipisicing elit. Eligendi, blanditiis!.</span></li>
                <li class="lh-lg"><span class="text-light fs--1 text-decoration-none">Posyandu 2: Jl. Lorem ipsum dolor sit amet consectetur.</span></li>
                <li class="lh-lg"><span class="text-light fs--1 text-decoration-none">Posyandu 3: Jl. Lorem ipsum dolor sit amet consectetur.</span></li>
              </ul>
            </div>
          </div>
        </div> --}}
        {{-- <div class="container pt-5"> --}}
        <div class="container">
          <div class="row">
            <div class="col-12">
              <div class="text-center">
                <p class="text-white mb-0">&copy; {{date('Y')}} All right reserved | Zaki Maulana Iskhak Iskhak 202153143
                </p>
              </div>
            </div>
          </div>
        </div><!-- end of .container-->

      </section>

    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->


<!-- Modal -->
<!-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Stimulasi, Deteksi dan Intervensi Dini Tumbuh Kembang Anak</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
				<p>
          Mengenal perkembangan pertumbuhan anak
          <br>
          Keberhasilan anak dalam mencapai pertumbuhan dan perkembangan yang optimal akan mempengaruhi masa depan suatu bangsa. Tahun-tahun pertama merupakan periode terpenting dalam pertumbuhan dan perkembangan baik positif maupun negatif. Nutrisi yang cukup, status kesehatan yang baik, pengasuhan yang benar dan stimulasi yang tepat akan membantu anak untuk tumbuh dan berkembang untuk mencapai kemampuan optimal.
          <br>
          Pengertian pertumbuhan dan perkembangan
          <br>
          Pertumbuhan adalah bertambahnya ukuran dan jumlah sel serta jaringan interseluler, berarti bertambahnya ukuran fisik dan struktur tubuh sebagian atau keseluruhan. Perkembangan adalah bertambahnya struktur dan fungsi tubuh yang lebih kompleks dalam kemampuan gerak, bicara, sosialisasi dan kemandirian. Pertumbuhan terjadi secara simultan dengan perkembangan. 
          <br>
          Faktor mempengaruhi tumbuh kembang anak
          <br>
          Kualitas tumbuh kembang anak merupakan hasil interaksi berbagai faktor yang mempengaruhi mulai dari faktor internal maupun eksternal. 
          <br>
          
				</p>
      </div>
    </div>
  </div>
</div> -->

@endsection
@section('js')
    <script>

      $(document).ready(function() {
        $('.buka').click(function(){
          $(this).hide();
          $('.tutup').show()
        });
        $('.tutup').click(function(){
          $(this).hide();
          $('.buka').show();
          $('#collapseExample').collapse('hide');
        });
      });
    </script>
@endsection
