<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Ubah Data</p>
                <h1 class="h3 mb-1">Portfolio Section</h1>
                <p class="text-muted mb-0">Form perubahan data untuk portfolio section</p>
            </div>
        </div>
    </div>

    <section class="row g-3">
        <div class="col-12 col-xl-12">
            <?php
            require_once 'function/PortfolioFunction.php';

            // Ambil data sesuai id-nya dari URL
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
            $ambil = $conn->query("SELECT * FROM portfolio_section WHERE id = $id");
            $data = $ambil ? $ambil->fetch_assoc() : null;

            if (!$data) {
                echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
            } else {
                if (isset($_POST['submit'])) {
                    // Sesuaikan nama fungsi update di PortfolioFunction.php (misal: updatePortfolio atau update)
                    $hasilUpdate = function_exists('updatePortfolio')
                        ? updatePortfolio($_POST, $_FILES)
                        : update($_POST);

                    if ($hasilUpdate > 0) {
                        echo "<script>
                            alert('Data berhasil diubah!');
                            document.location.href = 'index.php?page=portfolio';
                          </script>";
                    } else {
                        echo "<script>alert('Data gagal diubah / tidak ada perubahan!');</script>";
                    }
                }
            ?>
                <form class="panel needs-validation" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($data['id']) ?>" />
                    <input type="hidden" name="gambarLama" value="<?= htmlspecialchars($data['gambar']) ?>">

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label" for="judul">Judul</label>
                            <input class="form-control" id="judul" type="text" name="judul" required
                                value="<?= htmlspecialchars($data['judul'] ?? '') ?>">
                            <div class="invalid-feedback">Judul wajib diisi.</div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label" for="deskripsi">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required><?= htmlspecialchars($data['deskripsi'] ?? '') ?></textarea>
                            <div class="invalid-feedback">Deskripsi wajib diisi.</div>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label d-block">Gambar Saat Ini:</label>
                            <img src="../asset/img/<?= htmlspecialchars($data['gambar']) ?>" alt="" style="width: 200px; height: auto; margin-bottom: 10px;" />
                        </div>

                        <div class="col-md-12">
                            <label class="form-label" for="gambar">Gambar Portfolio Baru (Opsional)</label>
                            <input class="form-control" id="gambar" name="gambar" type="file">
                            <div class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button class="btn btn-primary" type="submit" name="submit">
                            <i class="bi bi-send" aria-hidden="true"></i> Update Data
                        </button>
                    </div>
                </form>
            <?php } ?>
        </div>
    </section>
</div>