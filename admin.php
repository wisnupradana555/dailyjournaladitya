<?php
session_start();

include "koneksi.php";  

//check jika belum ada user yang login arahkan ke halaman login
if (!isset($_SESSION['username'])) { 
	header("location:login.php"); 
} 
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JurnalHarianSaya - Adit</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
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
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Jurnal Harian Adit</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=article">Article</a>
                    </li> 
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-success fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $_SESSION['username']?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li> 
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <section id="content" class="p-5 flex-grow-1">
        <div class="container"> 
            <?php
                if (isset($_GET['page'])) {
            ?>
                <h4 class="lead display-6 pb-2 border-bottom border-success-subtle"><?= ucfirst($_GET['page'])?></h4>
            <?php
                include($_GET['page'].".php");
            } else {
            ?>
                <h4 class="lead display-6 pb-2 border-bottom border-success-subtle">Dashboard</h4>
            <?php
                include("dashboard.php");
            }
            ?>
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
</body>
</html>