<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bootstrap demo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <link rel="stylesheet" href="style.css">
</head>

<body>



  <!-- navbar -->

  <nav class="navbar navbar-expand-lg navbar-light sticky-top" style="background-color: #11daabff; color: #fff;; border-radius: 20px; margin: 20px auto; width: 95%; box-shadow: 0 4px 20px rgba(0,0,0,0.1);">

    <div class="container">
      <!-- Brand di kiri -->
      <a class="navbar-brand fw-bold" href="#home">BrandKu</a>

      <!-- Tombol toggle untuk layar kecil -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu di kanan -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav align-items-lg-center">
          <li class="nav-item"><a class="nav-link" href="#home">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#produk">Produk</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
          <li class="nav-item ms-lg-3">
            <button class="btn btn-success" type="button">Pesan Sekarang</button>
          </li>
        </ul>
      </div>
    </div>
  </nav>


  <!-- end nav -->
  <!-- home -->
  <!-- HERO SECTION -->
  <section class="py-5" id="home" style="background-color: #fafafaff;">
    <div class="container">
      <div class="row align-items-center">

        <!-- 🖼️ Kolom Kiri: Carousel (lebih besar) -->
        <div class="col-12 col-lg-7 mb-4 mb-lg-0">
          <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-inner rounded-4 shadow">
              <div class="carousel-item active">
                <img src="assets/1.png" class="d-block w-100" alt="Produk 1" style="height:450px; object-fit:cover;">
              </div>
              <div class="carousel-item">
                <img src="assets/2.png" class="d-block w-100" alt="Produk 2" style="height:450px; object-fit:cover;">
              </div>
              <div class="carousel-item">
                <img src="assets/3.png" class="d-block w-100" alt="Produk 3" style="height:450px; object-fit:cover;">
              </div>
            </div>

            <!-- Navigasi Carousel -->
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
              <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>

        <!-- 💬 Kolom Kanan: Konten Promosi -->
        <div class="col-12 col-lg-4 text-center text-lg-start ps-lg-4 fade-in-right">
          <h1 class="fw-bold mb-3">
            Nikmati Kelezatan <br><span class="text-success">Frozen Food Premium</span>
          </h1>
          <p class="lead mb-4">
            Produk berkualitas premium dengan harga yang bersahabat.
          </p>
          <a href="#produk" class="btn btn-success btn-lg me-2">Lihat Produk</a>
          <a href="#kontak" class="btn btn-outline-success btn-lg">Hubungi Kami</a>
        </div>

      </div>
    </div>
  </section>

  <!-- end home -->
  <!-- produk -->
  <!-- SECTION PRODUK BEST SELLER -->
  <section id="produk" class="py-5" style="background-color: #b5f8e0ff;">
    <div class="container text-center">
      <h2 class="fw-bold mb-4 text-bold fade-up">PRODUK BEST SELLER</h2>
      <p class="text-muted mb-5 fade-up" style="animation-delay: 0.2s;">
        Nikmati kelezatan makanan frozen premium yang praktis, higienis, dan siap saji kapan pun Anda mau!
      </p>

      <div class="row g-4">
        <!-- Card 1 -->
        <!-- Card 1 -->
        <div class="col-12 col-md-4 fade-up" style="animation-delay: 0.3s;">
          <div class="card shadow-sm border-0 h-100" style="border-radius: 20px;">
            <img src="assets/bak.png" class="card-img-top" alt="Bakso Premium" style="height:230px; object-fit:cover; border-top-left-radius:20px; border-top-right-radius:20px;">
            <div class="card-body">
              <h5 class="card-title fw-semibold" style="color: #155E38;">Bakso Premium</h5>
              <p class="card-text" style="color: #437E5E;">
                Bakso kenyal dengan daging sapi pilihan dan bumbu khas — nikmat disantap kapan pun, tinggal rebus dan sajikan!
              </p>
            </div>
          </div>
        </div>

        <!-- Card 2 -->
        <div class="col-12 col-md-4 fade-up" style="animation-delay: 0.5s;">
          <div class="card shadow-sm border-0 h-100" style="border-radius: 20px;">
            <img src="assets/otak.png" class="card-img-top" alt="Otak-otak Ikan" style="height:230px; object-fit:cover; border-top-left-radius:20px; border-top-right-radius:20px;">
            <div class="card-body">
              <h5 class="card-title fw-semibold" style="color: #155E38;">Otak-otak Ikan</h5>
              <p class="card-text" style="color: #437E5E;">
                Terbuat dari daging ikan segar, otak-otak kami punya tekstur lembut dan rasa gurih yang bikin ketagihan.
              </p>
            </div>
          </div>
        </div>

        <!-- Card 3 -->
        <div class="col-12 col-md-4 fade-up" style="animation-delay: 0.7s;">
          <div class="card shadow-sm border-0 h-100" style="border-radius: 20px;">
            <img src="assets/nug.png" class="card-img-top" alt="Nugget Ayam Crispy" style="height:230px; object-fit:cover; border-top-left-radius:20px; border-top-right-radius:20px;">
            <div class="card-body">
              <h5 class="card-title fw-semibold" style="color: #155E38;">Nugget Ayam Crispy</h5>
              <p class="card-text" style="color: #437E5E;">
                Gurih dan renyah setiap gigitan! Nugget ayam berkualitas tinggi ini cocok untuk camilan atau lauk cepat saji.
              </p>
            </div>
          </div>
        </div>

      </div>
      <!-- Tombol ke Kontak -->
      <div class="mt-5 fade-up" style="animation-delay: 0.9s;">
        <a href="#contact" class="btn btn-success btn-lg px-4">
          Hubungi Kami
        </a>
      </div>
    </div>
  </section>

  <!-- end produk -->

  <!-- SECTION TENTANG KAMI -->
  <section id="tentang" class="py-5" style="background-color: #ffffffff;">
    <div class="container">
      <div class="row align-items-center flex-md-row-reverse">

        <!-- Gambar ilustrasi -->
        <div class="col-12 col-md-6 mb-4 mb-md-0 text-center">
          <img src="assets/tentang.png" alt="Tentang Kami" class="img-fluid rounded-4 shadow-sm" style="max-height: 400px; object-fit: cover;">
        </div>

        <!-- Teks Tentang Kami -->
        <div class="col-12 col-md-6 text-center">
          <h2 class="fw-bold mb-3 text-bold" ">TENTANG KAMI</h2>
          <p class=" lead mb-4" style="color: #256D4C;">
            Kami adalah penyedia <strong>frozen food berkualitas tinggi</strong> yang telah dipercaya banyak pelanggan.
            Setiap produk kami dibuat dari bahan segar pilihan dan diolah dengan proses higienis
            untuk menghadirkan rasa yang lezat, bergizi, dan praktis.
            </p>
            <p class="mb-4" style="color: #437E5E;">
              Dari <strong>bakso, otak-otak, hingga nugget</strong>, semua produk kami dikemas dengan teknologi modern
              agar kesegarannya tetap terjaga sampai ke meja makan Anda.
              Kami berkomitmen menjadi solusi makanan cepat saji yang tetap sehat dan nikmat untuk seluruh keluarga.
            </p>
            <a href="#produk" class="btn btn-success btn-lg shadow-sm">Lihat Produk Kami</a>
        </div>
      </div>
    </div>
  </section>



  <!-- SECTION TESTIMONI -->
  <section id="testimoni" class="py-5" style="background-color: #b9efdaff;">
    <div class="container text-center">
      <h2 class="fw-bold mb-5 text-bold" ;">Apa Kata Mereka?</h2>

      <div class="row g-4">
        <!-- Testimoni Card 1 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body">
              <p class="fst-italic">“Baksonya enak banget! Rasanya mirip buatan rumah dan gak alot.”</p>
              <h6 class="fw-bold text-success mt-3">— Rina, Lampung</h6>
            </div>
          </div>
        </div>

        <!-- Testimoni Card 2 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body">
              <p class="fst-italic">“Anak-anak suka banget sama nuggetnya, teksturnya lembut dan gurih.”</p>
              <h6 class="fw-bold text-success mt-3">— Dimas, Palembang</h6>
            </div>
          </div>
        </div>

        <!-- Testimoni Card 3 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body">
              <p class="fst-italic">“Otak-otaknya fresh banget, gak amis, cocok banget buat stok di rumah.”</p>
              <h6 class="fw-bold text-success mt-3">— Sari, Bandar Lampung</h6>
            </div>
          </div>
        </div>

        <!-- Testimoni Card 4 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body">
              <p class="fst-italic">“Harga bersahabat tapi kualitas premium. Pasti repeat order!”</p>
              <h6 class="fw-bold text-success mt-3">— Bayu, Metro</h6>
            </div>
          </div>
        </div>

        <!-- Testimoni Card 5 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body">
              <p class="fst-italic">“Suka banget sama pelayanan cepat dan produknya tetap beku sampai rumah.”</p>
              <h6 class="fw-bold text-success mt-3">— Lestari, Pringsewu</h6>
            </div>
          </div>
        </div>

        <!-- Testimoni Card 6 -->
        <div class="col-md-4">
          <div class="card h-100 shadow-sm border-0 rounded-4">
            <div class="card-body">
              <p class="fst-italic">“Cita rasanya autentik banget! Cocok buat ide jualan juga nih.”</p>
              <h6 class="fw-bold text-success mt-3">— Yoga, Mesuji</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end testimoni -->

  <!-- SECTION KONTAK -->
  <section id="kontak" class="py-5" style="background-color: #E9F7EF;">
    <div class="container">
      <div class="row align-items-center">

        <!-- Teks Kontak -->
        <div class="col-12 col-md-6 mb-4 mb-md-0 ">
          <h2 class="fw-bold mb-3 text-center text-bold" ">Hubungi Kami</h2>
          <p class=" lead mb-4" style="color: #2E7D52;">
            Tertarik dengan produk <strong>frozen food kami?</strong>
            Kami siap melayani pemesanan dan pertanyaan Anda dengan cepat dan ramah.
            Jangan ragu untuk menghubungi kami melalui kontak di bawah ini!
            </p>

            <ul class="list-unstyled" style="color: #256D4C; font-size: 1.1rem;">
              <li class="mb-2"><i class="bi bi-telephone-fill text-success me-2"></i> +62 812 3456 7890</li>
              <li class="mb-2"><i class="bi bi-envelope-fill text-success me-2"></i> info@frozenku.com</li>
              <li class="mb-2"><i class="bi bi-geo-alt-fill text-success me-2"></i> Jl. Raya negrisakti No. 88, Lampung</li>
            </ul>

            <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-success btn-lg mt-3 shadow-sm">
              <i class="bi bi-whatsapp me-2"></i>Chat via WhatsApp
            </a>
        </div>

        <!-- Form Kontak -->
        <div class="col-12 col-md-6">
          <div class="card border-0 rounded-4 shadow-sm p-4">
            <h5 class="fw-bold mb-3 text-success">Kirim Pesan</h5>
            <form>
              <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" class="form-control" id="name" placeholder="Masukkan nama Anda">
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" placeholder="Masukkan email Anda">
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Pesan</label>
                <textarea class="form-control" id="message" rows="4" placeholder="Tulis pesan Anda di sini..."></textarea>
              </div>
              <button type="submit" class="btn btn-success w-100">Kirim Pesan</button>
            </form>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- end kontak -->

  <!-- FOOTER -->
  <footer class="text-center text-lg-start text-white pt-5" style="background-color: #146C43;">
    <div class="container pb-4">
      <div class="row">

        <!-- Brand -->
        <div class="col-lg-4 col-md-6 mb-4 mb-md-0 text-center text-md-start">
          <h4 class="fw-bold mb-3">FrozenKu</h4>
          <p>
            Penyedia <strong>frozen food berkualitas tinggi</strong> yang praktis, lezat, dan bergizi.
            Selalu segar sampai ke meja makan Anda!
          </p>
        </div>

        <!-- Navigasi -->
        <div class="col-lg-4 col-md-6 mb-4 mb-md-0">
          <h5 class="fw-bold mb-3">Menu</h5>
          <ul class="list-unstyled">
            <li><a href="#home" class="text-white text-decoration-none">Beranda</a></li>
            <li><a href="#produk" class="text-white text-decoration-none">Produk</a></li>
            <li><a href="#tentang" class="text-white text-decoration-none">Tentang Kami</a></li>
            <li><a href="#testimoni" class="text-white text-decoration-none">Testimoni</a></li>
            <li><a href="#kontak" class="text-white text-decoration-none">Kontak</a></li>
          </ul>
        </div>

        <!-- Kontak -->
        <div class="col-lg-4 col-md-12 text-center text-md-start">
          <h5 class="fw-bold mb-3">Kontak Kami</h5>
          <ul class="list-unstyled">
            <li><i class="bi bi-telephone-fill me-2"></i> +62 812 3456 7890</li>
            <li><i class="bi bi-envelope-fill me-2"></i> info@frozenku.com</li>
            <li><i class="bi bi-geo-alt-fill me-2"></i> Jl. Raya Mesuji No. 88, Lampung</li>
          </ul>
          <div class="mt-3">
            <a href="https://wa.me/6281234567890" target="_blank" class="text-white fs-4 me-3"><i class="bi bi-whatsapp"></i></a>
            <a href="#" class="text-white fs-4 me-3"><i class="bi bi-instagram"></i></a>
            <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!-- Copyright -->
    <div class="text-center py-3 mt-4" style="background-color: #0F5132;">
      <small>© 2025 <strong>FrozenKu</strong>. All Rights Reserved.</small>
    </div>
  </footer>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>

<script>
  document.addEventListener("DOMContentLoaded", function() {
    const fadeElems = document.querySelectorAll('.fade-up');

    function checkScroll() {
      fadeElems.forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight - 100) {
          el.classList.add('visible');
        }
      });
    }

    window.addEventListener('scroll', checkScroll);
    checkScroll();
  });
</script>


</html>