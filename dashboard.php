<?php
// 1. Sertakan koneksi database
include "koneksi.php";

// 2. Query untuk menghitung jumlah artikel
$sql_article = "SELECT * FROM article";
$hasil_article = $conn->query($sql_article);
$jumlah_article = $hasil_article->num_rows;

// 3. Query untuk menghitung jumlah gallery
$sql_gallery = "SELECT * FROM gallery";
$hasil_gallery = $conn->query($sql_gallery);
$jumlah_gallery = $hasil_gallery->num_rows;
?>

<div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center pt-4">
    
    <div class="col">
        <a href="admin.php?page=article" class="text-decoration-none text-dark">
            <div class="card border border-danger mb-3 shadow h-100" style="max-width: 18rem; transition: transform 0.2s;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="p-3">
                            <h5 class="card-title"><i class="bi bi-newspaper"></i> Article</h5> 
                        </div>
                        <div class="p-3">
                            <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_article; ?></span>
                        </div> 
                    </div>
                </div>
            </div>
        </a>
    </div> 

    <div class="col">
        <a href="admin.php?page=gallery" class="text-decoration-none text-dark">
            <div class="card border border-danger mb-3 shadow h-100" style="max-width: 18rem; transition: transform 0.2s;">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="p-3">
                            <h5 class="card-title"><i class="bi bi-camera"></i> Gallery</h5> 
                        </div>
                        <div class="p-3">
                            <span class="badge rounded-pill text-bg-danger fs-2"><?php echo $jumlah_gallery; ?></span>
                        </div> 
                    </div>
                </div>
            </div>
        </a>
    </div> 

</div>

<style>
    .card:hover {
        transform: scale(1.05); /* Membesar sedikit saat di-hover */
        cursor: pointer;
    }
</style>