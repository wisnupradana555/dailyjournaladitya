<?php
session_start();
include "koneksi.php";

// Jika user sudah login, langsung arahkan ke admin.php
if (isset($_SESSION['username'])) {
    header("location:admin.php");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['user'];
  $password = md5($_POST['pass']);

  $stmt = $conn->prepare("SELECT username 
                          FROM user 
                          WHERE username=? AND password=?");

  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $hasil = $stmt->get_result();
  $row = $hasil->fetch_array(MYSQLI_ASSOC);
  if (!empty($row)) {
    $_SESSION['username'] = $row['username'];
    header("location:admin.php");
  } else {
    header("location:login.php");
  }
  $stmt->close();
  $conn->close();
} else {
?>
    <!DOCTYPE html>
    <html lang="id" data-bs-theme="light">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login - JurnalHarianSaya</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    </head>
    <body class="bg-success-subtle">
        <div class="container mt-5 pt-5">
            <div class="row">
                <div class="col-12 col-sm-8 col-md-6 m-auto">
                    <div class="card border-0 shadow rounded-5">
                        <div class="card-body p-4">
                            <div class="text-center mb-3">
                                <i class="bi bi-person-circle h1 display-4"></i>
                                <p class="h5 mt-2">Jurnal Harian Saya</p>
                                <hr />
                            </div>
                            <form action="" method="post">
                                <input
                                    type="text"
                                    name="user"
                                    class="form-control my-4 py-2 rounded-4"
                                    placeholder="Username"
                                    required
                                />
                                <input
                                    type="password"
                                    name="pass"
                                    class="form-control my-4 py-2 rounded-4"
                                    placeholder="Password"
                                    required
                                />
                                <div class="text-center my-3 d-grid">
                                    <button class="btn btn-success rounded-4">Login</button>
                                </div>
                            </form>
                            
                            <div class="text-center mt-2">
                                <a href="index.php" class="btn btn-secondary rounded-4 px-4">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                                </a>
                            </div>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    </body>
    </html>
<?php
}
?>