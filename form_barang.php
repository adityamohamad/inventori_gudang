<?php
include 'config/koneksi.php';

if (isset($_SESSION['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">'
        . $_SESSION['success'] .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">'
        . $_SESSION['error'] .
        '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>';
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Page | Pengambilan & Pengembalian</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Mukta:wght@200;300;400;500;600;700;800&family=Abel:wght@400&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">

    <!-- Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">

    <!-- =======================================================
  * Template Name: Visible
  * Template URL: https://bootstrapmade.com/visible-bootstrap-agency-template/
  * Updated: May 22 2025 with Bootstrap v5.3.6
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

    <header id="header" class="header d-flex align-items-center position-relative">
        <div class="container-fluid position-relative d-flex align-items-center justify-content-between">

            <a href="home.php" class="logo d-flex align-items-center">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="assets/img/logo.webp" alt=""> -->
                <h1 class="sitename">Home</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="home.php" class="active">Home</a></li>
                    </li>
                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>
    </header>

    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 hero-content" data-aos="fade-up" data-aos-delay="100">

                        <h1 class="title">
                            Inventory <span class="highlight">Gudang</span>
                        </h1>

                        <div class="description">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam vitae fermentum risus. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Proin egestas, urna at rhoncus gravida.</p>
                        </div>

                        <div class="hero-buttons">
                            <a href="#stats" class="primary-btn">
                                Our Services
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
            </div>
        </section><!-- /Hero Section -->

        <!-- About Section -->
        <section id="about" class="about section light-background">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <span class="description-title">Pengembalian & Pengambilan</span>
                <h2>Barang</h2>
            </div><!-- End Section Title -->

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Features Alt Section -->
                <section id="features-alt" class="features-alt section">

                    <div class="container" data-aos="fade-up" data-aos-delay="100">

                        <div class="row g-4">
                            <div class="col-lg-4">
                                <ul class="nav nav-tabs flex-column" role="tablist" data-aos="fade-right" data-aos-delay="200">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-bs-toggle="tab" data-bs-target="#features-alt-tab-1" role="tab">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-box">
                                                    <i class="bi bi-box-seam"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h2>Pengembalian Barang</h2>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-bs-toggle="tab" data-bs-target="#features-alt-tab-2" role="tab">
                                            <div class="d-flex align-items-center">
                                                <div class="icon-box">
                                                    <i class="bi bi-box-seam"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h2>Pengambilan Barang</h2>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <div class="col-lg-8">
                                <div class="tab-content" data-aos="fade-up" data-aos-delay="300">

                                    <!-- Bagian Form Masuk Barang -->
                                    <div class="tab-pane fade active show" id="features-alt-tab-1" role="tabpanel">
                                        <div class="content-box">
                                            <div class="row g-4">
                                                <div class="form-container">
                                                    <h3>Send Message</h3>
                                                    <p>Masukan barang yang sudah dipinjam</p>

                                                    <form method="POST" action="proses_stock_masuk.php">
                                                        <!-- Barang -->
                                                        <div class="form-floating mb-3">
                                                            <select class="form-select bg-dark text-white border-0" id="barangInput" name="id_barang" required>
                                                                <option value="">-- Pilih Barang --</option>
                                                                <?php
                                                                $data = mysqli_query($conn, "SELECT * FROM barang");
                                                                while ($d = mysqli_fetch_array($data)) {
                                                                    echo "<option value='{$d['id']}'>{$d['nama_barang']} (Stok: {$d['stok']})</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                            <label for="barangInput" class="text-white">Barang</label>
                                                        </div>

                                                        <!-- Jumlah -->
                                                        <div class="form-floating mb-3">
                                                            <input type="number" class="form-control bg-dark text-white border-0" id="jumlahInput" name="jumlah" min="1" placeholder="Jumlah" required>
                                                            <label for="jumlahInput" class="text-white">Jumlah</label>
                                                        </div>

                                                        <!-- Tanggal -->
                                                        <div class="form-floating mb-4">
                                                            <input type="date" class="form-control bg-dark text-white border-0" id="tanggalInput" name="tanggal" placeholder="Tanggal" required>
                                                            <label for="tanggalInput" class="text-white">Tanggal</label>
                                                        </div>

                                                        <!-- Tombol -->
                                                        <div class="d-grid">
                                                            <button type="submit" class="btn btn-primary rounded-3" style="background: linear-gradient(to right, #0dcaf0, #0d6efd); border: none;">
                                                                Kirim <i class="bi bi-send-fill ms-2"></i>
                                                            </button>
                                                        </div>
                                                    </form>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bagian Akhir Form Masuk Barang -->


                                    <!-- Bagian Form Ambil Barang -->
                                    <div class="tab-pane fade" id="features-alt-tab-2" role="tabpanel">
                                        <div class="content-box">
                                            <div class="row g-4">
                                                <div class="form-container">
                                                    <h3>Send Message</h3>
                                                    <p>Ambil barang yang sudah di approve</p>

                                                    <form method="POST" action="proses_stock_keluar.php">
                                                        <!-- Barang -->
                                                        <div class="form-floating mb-3">
                                                            <select class="form-select bg-dark text-white border-0" id="barangInput" name="id_barang" required>
                                                                <option value="">-- Pilih Barang --</option>
                                                                <?php
                                                                $data = mysqli_query($conn, "SELECT * FROM barang");
                                                                while ($d = mysqli_fetch_array($data)) {
                                                                    echo "<option value='{$d['id']}'>{$d['nama_barang']} (Stok: {$d['stok']})</option>";
                                                                }
                                                                ?>
                                                            </select>
                                                            <label for="barangInput" class="text-white">Barang</label>
                                                        </div>

                                                        <!-- Jumlah -->
                                                        <div class="form-floating mb-3">
                                                            <input type="number" class="form-control bg-dark text-white border-0" id="jumlahInput" name="jumlah" min="1" placeholder="Jumlah" required>
                                                            <label for="jumlahInput" class="text-white">Jumlah</label>
                                                        </div>

                                                        <!-- Tanggal -->
                                                        <div class="form-floating mb-4">
                                                            <input type="date" class="form-control bg-dark text-white border-0" id="tanggalInput" name="tanggal" placeholder="Tanggal" required>
                                                            <label for="tanggalInput" class="text-white">Tanggal</label>
                                                        </div>

                                                        <!-- Tombol -->
                                                        <div class="d-grid">
                                                            <button type="submit" class="btn btn-primary rounded-3" style="background: linear-gradient(to right, #0dcaf0, #0d6efd); border: none;">
                                                                Kirim <i class="bi bi-send-fill ms-2"></i>
                                                            </button>
                                                        </div>
                                                    </form>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Bagian Akhir Keluar Masuk Barang -->

                                </div>
                            </div>
                        </div>

                    </div>
                </section><!-- /Features Alt Section -->

            </div>

        </section><!-- /About Section -->

    </main>

    <footer id="footer" class="footer">

        <div class="container footer-top">
            <div class="row gy-4">
                <div class="col-lg-5 col-md-12 footer-about">
                    <a href="index.html" class="logo d-flex align-items-center">
                        <span class="sitename">Inventori Barang</span>
                    </a>
                    <p>Cras fermentum odio eu feugiat lide par naso tierra. Justo eget nada terra videa magna derita valies darta donna mare fermentum iaculis eu non diam phasellus.</p>
                </div>
            </div>
        </div>

    </footer>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>

    <!-- Main JS File -->
    <script src="assets/js/main.js"></script>

</body>

</html>