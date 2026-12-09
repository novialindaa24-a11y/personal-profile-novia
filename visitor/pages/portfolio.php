<?php
include 'visitor/database/connection.php';
$query = "SELECT * FROM portfolio_section";
$result = mysqli_query($conn, $query);
?>
<section id="portfolio" class="portfolio section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Dokumentasi Kegiatan</h2>
    </div>

    <div class="container">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
                <li data-filter="*" class="filter-active">Semua</li>
                <li data-filter=".filter-app">Kegiatan Sekolah</li>
                <li data-filter=".filter-product">Ekstrakulikuler</li>
                <li data-filter=".filter-branding">PKL</li>
            </ul>

            <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">

                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <?php
                        $teks = strtolower($row['judul'] . ' ' . $row['deskripsi']);
                        $filterClass = 'filter-app';

                        if (strpos($teks, 'pkl') !== false) {
                            $filterClass = 'filter-branding';
                        } elseif (strpos($teks, 'ekstrakulikuler') !== false) {
                            $filterClass = 'filter-product';
                        }
                        ?>


                        <div class="col-lg-4 col-md-6 portfolio-item isotope-item <?= $filterClass; ?>">
                            <div class="portfolio-content h-100">
                                <img src="asset/img/<?= $row['gambar'] ?>" class="img-fluid" alt="<?= htmlspecialchars($row['judul']); ?>" />
                                <div class="portfolio-info">
                                    <h4><?= htmlspecialchars($row['judul']); ?></h4>
                                    <p><?= htmlspecialchars($row['deskripsi']); ?></p>
                                    <a href="admin/asset/img/<?= htmlspecialchars($row['gambar']); ?>" title="<?= htmlspecialchars($row['judul']); ?>"
                                        data-gallery="portfolio-gallery" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p class="text-center">Belum ada dokumentasi kegiatan.</p>
                <?php endif; ?>

            </div>
        </div>
    </div>
</section>