<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoby Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
html { scroll-behavior: smooth; }
body { background:#f5f7fa; }

/* NAVBAR */
.navbar { background:#ffffff !important; box-shadow:0 2px 10px rgba(0,0,0,0.1); }
.nav-link { color:#333 !important; font-weight:500; }
.nav-link:hover { color:#0d6efd !important; }

/* HERO */
#hero {
  height:100vh;
  background:url('juga.jpg') center/cover no-repeat;
  position:relative;
}
#hero::before {
  content:"";
  position:absolute;
  top:0; left:0; width:100%; height:100%; /* Mengubah width menjadi 100% agar overlay penuh */
  background:linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.7));
}
#hero .content {
  position:relative; z-index:2;
  color:white; text-align:center; top:50%; transform:translateY(-50%); /* Mengubah posisi ke tengah vertikal */
}
#hero h1 { font-size:3.5rem; text-shadow:0 4px 12px rgba(0,0,0,0.5); }
#hero p { font-size:1.2rem; }

/* ABOUT SECTION */
#about .card {
  border:none; border-radius:20px;
  box-shadow:0 4px 20px rgba(0,0,0,0.1);
}
#about img { width:160px; height:160px; object-fit:cover; }

/* GALLERY CARDS */
.gallery-card {
  background:white; border-radius:20px;
  padding:20px;
  box-shadow:0 4px 15px rgba(0,0,0,0.1);
  transition:0.3s;
}
.gallery-card:hover { transform:translateY(-8px); box-shadow:0 6px 20px rgba(0,0,0,0.15); }
.gallery-card img { width:150px; height:150px; object-fit:cover; border-radius:50%; }

/* CONTACT SOCIALS */
.social-icons a {
    color: white;
    font-size: 2rem;
    margin: 0 15px;
    transition: transform 0.3s, color 0.3s;
}
.social-icons a:hover {
    transform: scale(1.1);
}
.social-icons .fa-whatsapp:hover { color: #25d366; }
.social-icons .fa-instagram:hover { color: #E1306C; }
.social-icons .fa-facebook:hover { color: #1877f2; }


/* FOOTER */
footer { background:white; padding:20px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
      <a class="navbar-brand" href="#"><img src="pandangan.jpg" width="35" class="rounded-circle me-2">Hoby Saya</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsExampleDefault">
          <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarsExampleDefault">
          <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link" href="#hero">Beranda</a></li>
              <li class="nav-item"><a class="nav-link" href="#about">Tentang</a></li>
              <li class="nav-item"><a class="nav-link" href="#gallery">Galeri</a></li>
              <li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>
          </ul>
      </div>
  </div>
</nav>

<section id="hero">
  <div class="content">
      <h1>Menjelajahi Kepribadian Saya Melalui Hoby</h1>
      <p>Selamat datang di dunia saya.</p>
      <a href="#gallery" class="btn btn-warning btn-lg mt-3">Lihat Hoby Saya</a>
  </div>
</section>

<section id="about" class="py-5">
  <div class="container">
      <div class="card p-5">
          <div class="row align-items-center">
              <div class="col-md-4 text-center">
                  <img src="aku.jpg" class="rounded-circle shadow">
              </div>
              <div class="col-md-8">
                  <h2 class="mb-3">Tentang Hobi Saya</h2>
                  <p>Saya Erlindawati Nduru Mahasiswa semester lima prodi 
                      sistem informasi akuntansi di Universitas Teknologi Digital Indonesia.
                      Saya memiliki beberapa hoby yang sangat saya tekuni
                      yaitu membaca mahwa/komik,memasak dan terakhir mendengarkan musik.</p>
                  <p>Ketika saya Membaca memberikan saya ketenangan pikiran dan membawa 
                      saya bertualang melalui ribuan ide dan kisah, yang seringkali saya 
                      jadikan inspirasi dikehidupan saya.Saat saya berada di dapur.Hoby memasak menjadi ekspresi 
                      kreativitas saya dalam meracik dan menyeimbangkan rasa, sambil ditemani alunan
                      musik yang berfungsi sebagai narasi emosional yang sempurna, baik untuk memacu 
                      energi saat memotong sayuran atau menenangkan jiwa saat menunggu adonan mengembang.</p>
              </div>
          </div>
      </div>
  </div>
</section>

<section id="gallery" class="py-5">
  <div class="container">
      <h2 class="text-center mb-5">Galeri Foto Hobby</h2>

      <div class="row g-4">
          <div class="col-md-4">
              <div class="gallery-card text-center">
                  <img src="buku.jpg" alt="Foto Buku Manhwa">
                  <h5 class="mt-3">Playlist Buku Komik/Mahwa</h5>
                  <button class="btn btn-outline-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalManhwa">
                      <i class="fas fa-book-open me-1"></i> Lihat Deskripsi
                  </button>
              </div>
          </div>

          <div class="col-md-4">
              <div class="gallery-card text-center">
                  <img src="makanan.jpg" alt="Foto Mie Sop Medan">
                  <h5 class="mt-3">Salah Satu Masakkan "Miesop Medan"</h5>
                  <button class="btn btn-outline-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalMemasak">
                      <i class="fas fa-utensils me-1"></i> Lihat Deskripsi
                  </button>
              </div>
          </div>

          <div class="col-md-4">
              <div class="gallery-card text-center">
                  <img src="musik.jpg" alt="Foto Headphone/Musik">
                  <h5 class="mt-3">Playlist Musik</h5>
                  <button class="btn btn-outline-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#modalMusik">
                      <i class="fas fa-music me-1"></i> Lihat Deskripsi
                  </button>
              </div>
          </div>
      </div>
  </div>
</section>

<section id="contact" class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h2>Kontak Saya</h2>
        <p>Hubungi saya jika ingin berkolaborasi atau sekadar menyapa!</p>
        
        <div class="social-icons mb-5">
            <a href="https://wa.me/nomor-anda" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            <a href="https://instagram.com/akun-anda" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://facebook.com/akun-anda" target="_blank" title="Facebook"><i class="fab fa-facebook"></i></a>
        </div>
        
        <form class="mx-auto" style="max-width: 500px;">
            <input type="text" class="form-control mb-3" placeholder="Nama Anda">
            <input type="email" class="form-control mb-3" placeholder="Email Anda">
            <textarea class="form-control mb-3" rows="4" placeholder="Pesan"></textarea>
            <button class="btn btn-primary w-100">Kirim</button>
        </form>
    </div>
</section>

<footer class="text-center">
    <p>&copy; 2023 Erlindawati Nduru. Dibuat dengan <i class="fas fa-heart text-danger"></i>.</p>
</footer>

<div class="modal fade" id="modalManhwa" tabindex="-1" aria-labelledby="modalManhwaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalManhwaLabel"><i class="fas fa-book-open text-primary me-2"></i> Detail Hobi: Membaca Manhwa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="buku.jpg" class="img-fluid rounded-3 mb-3" alt="Foto Komik" style="max-height: 250px;">
                <p>Membaca manhwa/webtoon adalah cara saya melarikan diri ke dunia fantasi yang menakjubkan. Saya sangat menyukai genre action,fantasy dan romance. 
                    Beberapa karya favorit saya adalah Day Time Star karena alur cerita dan gaya gambarnya yang unik. 
                    Hobi mengasah imajinasi dan kemampuan saya untuk menganalisis cerita secara visual.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMemasak" tabindex="-1" aria-labelledby="modalMemasakLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMemasakLabel"><i class="fas fa-utensils text-success me-2"></i> Detail Hobi: Miesop Medan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="makanan.jpg" class="img-fluid rounded-3 mb-3" alt="Foto Masakan" style="max-height: 250px;">
                <p>Miesop Medan adalah masakan andalan saya! Keunikan hidangan ini terletak pada kuah kaldu ayam yang kaya 
                    rempah dan disajikan dengan suwiran ayam,tahu, dan taburan bawang goreng yang melimpah.
                    Memasak adalah terapi bagi saya; proses meracik bumbu dan melihat keluarga dan teman menikmati 
                    hasil masakan saya adalah kepuasan yang luar biasa.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalMusik" tabindex="-1" aria-labelledby="modalMusikLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalMusikLabel"><i class="fas fa-music text-danger me-2"></i> Detail Hobi: Playlist Musik</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="musik.jpg" class="img-fluid rounded-3 mb-3" alt="Foto Musik" style="max-height: 250px;">
                <p>Musik adalah soundtrack hidup saya. Saya menyukai berbagai genre, mulai dari K-Pop hingga musik instrumental/klasik (untuk fokus saat belajar). 
                    Musik membantu mengatur mood saya—membuat saya semangat saat beraktivitas dan menenangkan saat lelah. 
                    Playlist saya selalu diperbarui sesuai dengan fase kehidupan yang sedang saya jalani.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>