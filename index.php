<?php
include "koneksi.php"; 
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JurnalHarianSaya - Adit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .bi-youtube {
            color: #ff0000;
        }
        .bi-instagram {
            color: #E1306C;
        }
        [data-bs-theme="dark"] .bi-youtube {
            color: #ff4444;
        }
        [data-bs-theme="dark"] .bi-instagram {
            color: #ff5d9e;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Jurnal Harian Adit</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#profile">Profile</a>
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
                        <a class="nav-link" href="login.php" target="_self">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="theme-toggler" aria-label="Ganti tema">
                            <i class="bi" id="theme-icon"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <section id="hero" class="text-center p-5 bg-success-subtle text-sm-start">
        <div class="container">
            <div class="d-sm-flex flex-sm-row-reverse align-items-center">
                <img src="images/banner.jpeg" class="img-fluid d-none d-sm-block" width="300" alt="hero image">
                <div>
                    <h1 class="fw-bold display-4">Aditya Wisnu Pradana</h1>
                    <h4 class="lead display-6">Seorang remaja dari Ambarawa sebuah kota kecamatan yang terletak di Kabupaten Semarang, Jawa Tengah.</h4>
                </div>
            </div>
        </div>
    </section>
    <section id="profile" class="p-5 bg-success-subtle">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3 text-center">Profil Mahasiswa</h1>
            <div class="row align-items-center justify-content-center">
                <div class="col-md-4 text-center">
                    <img src="images/banner.jpeg" alt="Foto Profil" class="img-fluid rounded-circle border border-4 border-white shadow mb-3" style="width: 300px; height: 300px; object-fit: cover;">
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <h3 class="fw-bold">Aditya Wisnu Pradana</h3>
                    <p class="lead">cukurukuk</p>
                    <table class="table table-borderless mx-auto mx-md-0" style="max-width: 400px; --bs-table-bg: transparent;">
                        <tr>
                            <th class="ps-0 w-25">NIM</th>
                            <td>: A11.2024.15762</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Prodi</th>
                            <td>: Teknik Informatika</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Email</th>
                            <td>: 111202415762@mhs.dinus.ac.id</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Telepon</th>
                            <td>: +62-812-2595-6470</td>
                        </tr>
                        <tr>
                            <th class="ps-0">Alamat</th>
                            <td>: Jl. Raya Ambarawa Bandungan No.60</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <!-- article begin -->
    <section id="article" class="text-center p-5">
    <section id="article" class="text-center p-5">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
            <?php
            $sql = "SELECT * FROM article ORDER BY tanggal DESC";
            $hasil = $conn->query($sql); 
            while($row = $hasil->fetch_assoc()){
            ?>
                <div class="col">
                    <div class="card h-100">
                        <img src="images/<?= $row["gambar"]?>" class="card-img-top" alt="article image" />
                        <div class="card-body">
                            <h5 class="card-title"><?= $row["judul"]?></h5>
                            <p class="card-text">
                                <?= $row["isi"]?>
                            </p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">
                                <?= $row["tanggal"]?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php
            }
            ?> 
        </div>
    </div>
    </section>
    <!-- article end -->
    <section id="gallery" class="text-center p-5 bg-success-subtle">
    <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
            <div class="carousel-inner">
                <?php
                // Ambil data dari tabel gallery
                $sql_gallery = "SELECT * FROM gallery ORDER BY tanggal DESC";
                $hasil_gallery = $conn->query($sql_gallery);
                $active = "active";
                while($row_gallery = $hasil_gallery->fetch_assoc()){
                ?>
                    <div class="carousel-item <?= $active; ?>">
                        <img src="images/<?= $row_gallery["gambar"] ?>" class="d-block w-100" alt="gallery image">
                    </div>
                <?php 
                    $active = "";
                }
                ?>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    </section>
    <section id="schedule" class="text-center p-5">
        <div class="container">
            <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah</h1>
            <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-primary text-white">SENIN</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                09.30-12.00<br>
                                Rekayasa Perangkat Lunak<br>
                                <strong>Ruang H.5.7</strong>
                            </li>
                            <li class="list-group-item">
                                12.30-15.00<br>
                                Probabilitas Dan Statistik<br>
                                <strong>Ruang H.5.6</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-secondary text-white">SELASA</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                08.40-10.20<br>
                                Technopreneurship<br>
                                <strong>Ruang H.5.8</strong>
                            </li>
                            <li class="list-group-item">
                                12.30-14.10<br>
                                Basis Data<br>
                                <strong>Ruang H.5.9</strong>
                            </li>
                            <li class="list-group-item">
                                14.10-15.50<br>
                                Basis Data<br>
                                <strong>Ruang Aula E.3</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-info text-white">RABU</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                07.00-08.40<br>
                                Basis Data<br>
                                <strong>Ruang D.2.K</strong>
                            </li>
                            <li class="list-group-item">
                                09.30-12.00<br>
                                Sistem Operasi<br>
                                <strong>Ruang H.3.11</strong>
                            </li>
                            <li class="list-group-item">
                                12.30-15.00<br>
                                Sistem Operasi<br>
                                <strong>Ruang H.5.12</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-success text-white">KAMIS</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                08.40-10.20<br>
                                Pemrograman Berbasis Web<br>
                                <strong>Ruang D.2.J</strong>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-danger text-white">JUMAT</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                Tidak ada jadwal kuliah
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-secondary text-white">SABTU</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                Tidak ada jadwal kuliah
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-header bg-dark text-white">MINGGU</div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">
                                Tidak ada jadwal kuliah
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer class="text-center p-5">
        <div>
            <a href="https://www.youtube.com/@adityawisnuuu" target="_blank"><i class="bi bi-youtube fs-3"></i></a>
            <a href="https://www.instagram.com/adityawisnuup/" target="_blank"><i class="bi bi-instagram fs-3"></i></a>
        </div>
        <div class="mt-3">
            Aditya Wisnu Pradana A11.2024.15762 &copy; 2025
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        const themeToggler = document.getElementById('theme-toggler');
        const themeIcon = document.getElementById('theme-icon');
        const rootHtml = document.documentElement;
        function applyTheme(theme) {
            rootHtml.setAttribute('data-bs-theme', theme);
            themeIcon.className = (theme === 'dark') ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
            localStorage.setItem('theme', theme);
        }
        const savedTheme = localStorage.getItem('theme') || 'light';
        applyTheme(savedTheme);
        themeToggler.addEventListener('click', (e) => {
            e.preventDefault();
            const currentTheme = rootHtml.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            applyTheme(newTheme);
        });
    </script>
</body>
</html>