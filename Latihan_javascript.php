<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="Logo.png" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">Journal HIRONO</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2 ms-lg-3">
              <button
                id="btn-dark"
                class="btn btn-dark btn-sm"
                type="button"
                title="Dark mode"
              >
                <i class="bi bi-moon-stars-fill"></i>
              </button>
              <button
                id="btn-light"
                class="btn bg-success-subtle btn-sm"
                type="button"
                title="Light mode"
              >
                <i class="bi bi-brightness-high-fill"></i>
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center p-5 bg-success-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-item-center">
          <img src="Untitled design (12).png" class="img-fluid" width="500" />
          <div>
            <h1 class="fw-bold display-4">The World of Hirono</h1>
            <br />
            <h4 class="lead display-6">
              Hirono adalah karakter ciptaan seniman Lang yang diproduksi Pop
              Mart, dikenal dengan sosoknya yang introspektif dan emosional.
              Website ini merangkum kabar rilis figur terbaru, kolaborasi lintas
              brand seperti Harry Potter, The Hundreds, dan CLOT, hingga toko
              dan pop-up bertema Hirono di Bangkok, Seoul, dan London. Setiap
              artikel dilengkapi tanggal dan sumber supaya mudah ditelusuri
              kembali.
            </h4>
            <span id="tanggal"></span>
            <span id="jam"></span>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->


<!-- article begin -->
<section id="article" class="text-center p-5">
  <div class="container">
    <h1 class="fw-bold display-4 pb-3">Article</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
      <?php
      $sql = "SELECT * FROM article ORDER BY tanggal DESC";
      $hasil = $conn->query($sql);

      while ($row = $hasil->fetch_assoc()) {
      ?>
      <!-- col begin -->
      <div class="col">
        <div class="card h-100">
          <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
          <div class="card-body">
          <h5 class="card-title"><?= $row['judul']?></h5>
          <p class="card-text">
            <?= $row['isi']?>
          </p>
        </div>
      <div class="card-footer">
        <small class="text-body-secondary"
          ><?= $row['tanggal']?>
        </small>
        </div>
      </div>
    </div> 
    <!-- col end --> 
      <?php
      }
      ?>
    </div>
  </div>
</section>
<!-- article end -->


    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-success-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <img
                src="HIRONO x Harry Potter.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
            <div class="carousel-item">
              <img
                src="L Sirkus.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
            <div class="carousel-item">
              <img
                src="Hirono X The Hundreds Series.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
            <div class="carousel-item">
              <img
                src="L Hirono Shelter Series.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
            <div class="carousel-item">
              <img
                src="L Hirono Road Journal Series-Plush Doll Pendant Blind Box.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
            <div class="carousel-item">
              <img
                src="L.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
            <div class="carousel-item">
              <img
                src="L Hirono Echo Series.jpg"
                class="d-block w-100"
                alt="Hirono"
                height="1200"
              />
            </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>
        <h4 class="mb-4">Jadwal Kuliah & Kegiatan Mahasiswa</h4>

        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
          <!-- Senin -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">Senin</div>
              <div class="card-body">
                <p class="fw-bold mb-1">09.30 - 12.00</p>
                <p class="mb-0">Logika Informatika</p>
                <p class="mb-0">Ruang H.3.8</p>
              </div>
              <div class="card-body">
                <p class="fw-bold mb-1">14.10 - 15.50</p>
                <p class="mb-0">Basis Data</p>
                <p class="mb-0">Ruang H.5.4</p>
              </div>
            </div>
          </div>

          <!-- Selasa -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">
                Selasa
              </div>
              <div class="card-body">
                <p class="fw-bold mb-1">07.00 - 09.30</p>
                <p class="mb-0">Sistem Operasi</p>
                <p class="mb-0">Ruang H.3.1</p>
              </div>
              <div class="card-body">
                <p class="fw-bold mb-1">12.30 - 15.00</p>
                <p class="mb-0">Rekayasa Perangkat Lunak</p>
                <p class="mb-0">Ruang H.5.8</p>
              </div>
            </div>
          </div>

          <!-- Rabu -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">Rabu</div>
              <div class="card-body">
                <p class="fw-bold mb-1">09.30 - 12.00</p>
                <p class="mb-0">Kriptografi</p>
                <p class="mb-0">Kulino</p>
              </div>
              <div class="card-body">
                <p class="fw-bold mb-1">12.30 - 14.10</p>
                <p class="mb-0">Pemrograman Berbasi WEB</p>
                <p class="mb-0">Ruang H.7.1</p>
              </div>
            </div>
          </div>

          <!-- Kamis -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">Kamis</div>
              <div class="card-body">
                <p class="fw-bold mb-1">-</p>
                <p class="mb-0">Belajar Mandiri</p>
                <p class="mb-0">Perpustakaan</p>
              </div>
            </div>
          </div>

          <!-- Jumat -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">Jumat</div>
              <div class="card-body">
                <p class="fw-bold mb-1">09.30 - 12.00</p>
                <p class="mb-0">Probabilitas dan Statistik</p>
                <p class="mb-0">Ruang H.3.2</p>
              </div>
              <div class="card-body">
                <p class="fw-bold mb-1">12.30 - 15.00</p>
                <p class="mb-0">Penambangan Data</p>
                <p class="mb-0">Kulino</p>
              </div>
            </div>
          </div>

          <!-- Sabtu -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">Sabtu</div>
              <div class="card-body">
                <p class="fw-bold mb-1">Libur</p>
                <p class="mb-0">Tidak ada jadwal kuliah</p>
              </div>
            </div>
          </div>

          <!-- Minggu -->
          <div class="col">
            <div class="card h-100">
              <div class="card-header bg-success text-white fw-bold">
                Minggu
              </div>
              <div class="card-body">
                <p class="fw-bold mb-1">Libur</p>
                <p class="mb-0">Tidak ada jadwal kuliah</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="p-4 p-md-5 bg-success-subtle">
      <div class="container">
        <h6 class="section-title display-4 text-center mb-4 fw-bold">
          Profile
        </h6>
        <div
          class="card profile-card shadow-sm mx-auto"
          style="max-width: 950px"
        >
          <div class="card-body p-4 p-lg-5">
            <div class="row align-items-center g-4">
              <div class="col-md-4 text-center">
                <!-- foto -->
                <img
                  src="L Foto.jpg"
                  alt="Foto profil Chintari Sayra Ardhana"
                  class="profile-photo img-fluid"
                  style="
                    width: 200px;
                    height: 200px;
                    border-radius: 50%;
                    object-fit: cover;
                  "
                />
                <!-- Nama  -->
                <h3 class="h5 fw-bold mt-3 mb-0 profile-mobile-name">
                  Chintari Sayra Ardhana
                </h3>
              </div>
              <div class="col-md-8">
                <h3 class="h4 fw-bold mb-3 profile-desktop-heading">
                  Profil Mahasiswa
                </h3>
                <div class="table-responsive">
                  <table
                    class="table table-borderless table-striped align-middle profile-table mb-0"
                  >
                    <tbody>
                      <tr>
                        <th scope="row">Nama</th>
                        <td>Chintari Sayra Ardhana</td>
                      </tr>
                      <tr>
                        <th scope="row">NIM</th>
                        <td>A11.2025.16278</td>
                      </tr>
                      <tr>
                        <th scope="row">Program Studi</th>
                        <td>Teknik Informatika</td>
                      </tr>
                      <tr>
                        <th scope="row">Email</th>
                        <td>111202516278@mhs.dinus.ac.id</td>
                      </tr>
                      <tr>
                        <th scope="row">Telepon</th>
                        <td>081378408198</td>
                      </tr>
                      <tr>
                        <th scope="row">Alamat</th>
                        <td>Jl.Mandala, Tembilahan</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <a href="https://www.instagram.com/syr_sayra?rpxt=MWN3c3d6ZXdycmJlaQ=="
          ><i class="bi bi-instagram h2 p-2"></i
        ></a>
        <a href="https://discord.com/1003639322655866981"
          ><i class="bi bi-discord h2 p-2"></i
        ></a>
        <a href="https://wa.me/6281378408198"
          ><i class="bi bi-whatsapp h2 p-2"></i
        ></a>
      </div>
      <br />
      <div>Chintari Sayra Ardhana &copy; HIRONO</div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>
    <!-- Tombol Back to Top -->

    <!-- Date & Time -->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script type="text/javascript">
      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();

        const arrBulan = [
          "1",
          "2",
          "3",
          "4",
          "5",
          "6",
          "7",
          "8",
          "9",
          "10",
          "11",
          "12",
        ];

        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }
      setInterval(tampilWaktu, 1000);
    </script>
    <!-- Date & Time -->

    <!-- Scroll to Top -->
    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
    </script>
    <!-- Scroll to Top -->

    <!-- Manipulasi CSS -->
    <script>
      const btnDark = document.getElementById("btn-dark");
      const btnLight = document.getElementById("btn-light");

      btnDark.addEventListener("click", () => {
        document.documentElement.setAttribute("data-bs-theme", "dark");
      });

      btnLight.addEventListener("click", () => {
        document.documentElement.setAttribute("data-bs-theme", "light");
      });
    </script>
    <!-- Manipulasi CSS -->
  </body>
</html>
