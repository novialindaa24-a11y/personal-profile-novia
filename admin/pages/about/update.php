<div class="container-fluid px-3 px-lg-4 py-4">
    <div class="page-heading">
        <div class="page-heading-copy">
            <span class="page-icon"><i class="bi bi-ui-checks-grid" aria-hidden="true"></i></span>
            <div>
                <p class="eyebrow mb-1">Update Data</p>
                <h1 class="h3 mb-1">About Section</h1>
                <p class="text-muted mb-0">Form perubahan data untuk about section</p>
            </div>
        </div>
    </div>

    <section class="row g-3 justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <?php
            require 'function/AboutFunction.php';

            // mengambil id dari URL
            $id = $_GET['id'];

            // mengambil data dari database berdasarkan id
            $ambil = $conn->query("SELECT * FROM about_section WHERE id=$id");

            // mengubah hasil query menjadi array
            $data = $ambil->fetch_assoc();

            // mengecek apakah tombol submit sudah diklik
            if (isset($_POST['submit'])) {

                // menjalankan fungsi update data
                if (updateabout($_POST) > 0) {

                    // menampilkan pesan berhasil dan kembali ke halaman About
                    echo "<script>
                        alert('Data berhasil diubah!');
                        document.location.href = 'index.php?page=about';
                    </script>";
                } else {

                    // menampilkan pesan gagal
                    echo "<script>alert('Data gagal diubah!');</script>";
                }
            }
            ?>

            <form class="panel needs-validation" method="POST" enctype="multipart/form-data">

                <!-- menyimpan id data yang sedang diubah -->
                <input type="hidden" name="id" value="<?= $data['id'] ?>" />

                <div class="row g-3">
                    <div class="col-md-12">

                        <!-- label untuk input judul -->
                        <label class="form-label" for="judul">Judul</label>

                        <!-- menampilkan judul lama dari database -->
                        <input class="form-control" id="judul" type="text" name="judul" required value="<?= $data['judul'] ?>">
                    </div>

                    <div class="col-md-12">

                        <!-- label untuk input deskripsi -->
                        <label class="form-label" for="deskripsi">Deskripsi</label>

                        <!-- menampilkan deskripsi lama dari database -->
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required><?= $data['deskripsi'] ?></textarea>
                    </div>

                    <!-- menampilkan gambar lama dari database -->
                    <img src="asset/img/<?= $data['gambar'] ?>" alt="Gambar About" style="width: 200px;height:auto" />

                    <div class="col-md-12">

                        <!-- label untuk memilih gambar baru -->
                        <label class="form-label" for="gambar">Gambar About</label>

                        <!-- memilih gambar baru, tidak wajib karena gambar lama bisa digunakan -->
                        <input class="form-control" id="gambar" name="gambar" type="file">

                        <div class="invalid-feedback">Gambar wajib diinput.</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">

                    <!-- tombol untuk mengirim perubahan data -->
                    <button class="btn btn-primary" type="submit" name="submit">
                        <i class="bi bi-send" aria-hidden="true"></i> Update Form
                    </button>
                </div>
            </form>
        </div>
    </section>
</div>