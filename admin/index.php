<?php
session_start();

// Proteksi halaman jika belum login akan otomatis ke halaman login
if (!isset($_SESSION['login'])) {
    header("location: pages/login/index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<?php include('partials/head.php') ?>

<body>
    <div class="admin-shell">
        <!-- Sidebar Start -->
        <?php include('components/sidebar.php') ?>
        <!-- Sidebar End -->


        <div class="admin-main">
            <!-- Header Start -->
            <?php include('components/header.php') ?>
            <!-- Header End-->

            <main class="dashboard-content">
                <?php
                $page = isset($_GET['page']) ? $_GET['page'] : "dashboard";
                // Fungsinya untuk mengubah halaman inti admin
                switch ($page) {
                    // untuk menamai halaman yang mau diarahkan
                    // Dashboard
                    case 'dashboard':
                        // halaman yang dibuka
                        include 'pages/dashboard.php';
                        // menahan unlimited looping
                        break;
                    // About Page
                    case 'about':
                        include 'pages/about/about.php';
                        break;
                    case 'about_tambah':
                        include 'pages/about/tambah.php';
                        break;
                    case 'about_update':
                        include 'pages/about/update.php';
                        break;

                    // Contact page
                    case 'contact':
                        include 'pages/contact/contact.php';
                        break;

                    // Hero page
                    case 'hero':
                        include 'pages/hero/hero.php';
                        break;
                    case 'hero-tambah':
                        include 'pages/hero/tambah.php';
                        break;
                    case 'hero-update':
                        include 'pages/hero/update.php';
                        break;

                    // Portfolio page
                    case 'portfolio':
                        include 'pages/portfolio/portfolio.php';
                        break;
                    case 'portfolio-tambah':
                        include 'pages/portfolio/tambah.php';
                        break;
                    case 'portfolio-update':
                        include 'pages/portfolio/update.php';
                        break;

                    default:
                        include 'pages/dashboard.php';
                        break;
                }
                ?>
            </main>
            <!-- Footer Start -->
            <?php include('components/footer.php') ?>
            <!-- Footer End -->
        </div>
    </div>

    <!-- Script Start -->
    <?php include('partials/script.php') ?>
    <!-- Script End -->
</body>

</html>