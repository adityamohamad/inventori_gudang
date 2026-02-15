<?php
include 'config/koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM permintaan_barang ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Page | Status Pinjam</title>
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

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <!-- Features Section -->
                <section id="features" class="features section">

                    <!-- Section Title -->
                    <div class="container section-title" data-aos="fade-up">
                        <span class="description-title">Status</span>
                        <h2>Permintaan</h2>
                    </div><!-- End Section Title -->

                    <div class="container" data-aos="fade-up" data-aos-delay="100">

                        <div class="additional-features" data-aos="fade-up" data-aos-delay="100">
                            <div class="row gx-4 gy-4">
                                <?php while ($row = mysqli_fetch_assoc($data)) : ?>
                                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                                        <div class="additional-feature-card bg-dark text-white p-4 rounded-4 shadow-sm border border-secondary h-100 d-flex flex-column justify-content-between">
                                            <div>
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <div class="icon-container">
                                                        <i class="bi bi-calendar-event" style="font-size: 2rem;"></i>
                                                    </div>
                                                    <div class="feature-tag px-3 py-1 rounded text-nowrap <?= ($row['status'] == 'Menunggu') ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
                                                        <i class="bi bi-info-circle"></i> <?= htmlspecialchars($row['status']) ?>
                                                    </div>
                                                </div>

                                                <h5 class="mb-2">Nama Event:</h5>
                                                <p class="mb-1 fw-semibold"><?= htmlspecialchars($row['nama_event']) ?></p>

                                                <h6 class="mt-3 mb-1">Tanggal:</h6>
                                                <p class="mb-1"><?= htmlspecialchars($row['tanggal']) ?></p>

                                                <h6 class="mt-3 mb-1">Deskripsi:</h6>
                                                <p class="mb-2"><?= htmlspecialchars($row['deskripsi']) ?></p>
                                            </div>

                                            <!-- Tombol Download Bukti -->
                                            <div class="text-end mt-3">
                                                <a href="cetak_bukti.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-light mt-3">
                                                    <i class="bi bi-download"></i> Download Bukti
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                        </div>



                    </div>
            </div>
            </div>

        </section><!-- /Features Section -->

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