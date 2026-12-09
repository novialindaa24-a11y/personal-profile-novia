<?php
include 'database/connection.php';

// Proses Tambah Data Portofolio (Nama fungsi disamakan menjadi 'tambahportofolio')
function tambahportofolio($portofolio)
{
    global $conn;

    // kirim data judul ke dalam kolom judul
    $judul = htmlspecialchars($portofolio['judul'] ?? '');
    $deskripsi = htmlspecialchars($portofolio['deskripsi'] ?? '');

    // kirim file gambar lewat uploadGambar
    $gambar = uploadGambar();

    if (!$gambar) {
        return 0;
    }

    $judulSafe = mysqli_real_escape_string($conn, $judul);
    $deskripsiSafe = mysqli_real_escape_string($conn, $deskripsi);
    $gambarSafe = mysqli_real_escape_string($conn, $gambar);

    // kirim semua data ke dalam kolom
    $query = "INSERT INTO portfolio_section (judul, deskripsi, gambar)
              VALUES ('$judulSafe', '$deskripsiSafe', '$gambarSafe')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}

function uploadGambar()
{
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // Cek apakah gambar sudah dipilih
    if ($error === 4) {
        echo "<script>alert('Pilih gambar terlebih dahulu!');</script>";
        return false;
    }

    // Cek ekstensi file
    $ekstensiValid = ['jpg', 'jpeg', 'png', 'webp'];
    $ekstensiGambar = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    if (!in_array($ekstensiGambar, $ekstensiValid)) {
        echo "<script>alert('Format file harus JPG, JPEG, PNG, atau WEBP!');</script>";
        return false;
    }

    // Cek ukuran file (maksimal 2MB)
    if ($ukuranFile > 2000000) {
        echo "<script>alert('Ukuran gambar maksimal 2MB!');</script>";
        return false;
    }

    // Buat nama file acak agar tidak bentrok
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Pindahkan file ke folder 'asset/img/'
    $targetDir = __DIR__ . '/../../asset/img/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    move_uploaded_file($tmpName, $targetDir . $namaFileBaru);

    return $namaFileBaru;
}

function update($portofolio)
{
    global $conn;

    // kirim id-nya ke proses update data
    $id = (int) ($portofolio['id'] ?? 0);
    $judul = htmlspecialchars($portofolio['judul'] ?? '');
    $deskripsi = htmlspecialchars($portofolio['deskripsi'] ?? '');
    $gambarLama = htmlspecialchars($portofolio['gambarLama'] ?? '');

    $targetDir = __DIR__ . 'asset/img/portfolio';

    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] === 4) {
        $gambar = $gambarLama;
    } else {
        $gambar = uploadGambar();
        // kalau gambarnya gak ada, maka tampilannya gagal
        if (!$gambar) {
            return false;
        }

        // Hapus file fisik gambar lama di folder asset/img/
        $pathGambarLama = $targetDir . basename($gambarLama);
        if ($gambarLama !== '' && file_exists($pathGambarLama) && is_file($pathGambarLama)) {
            unlink($pathGambarLama);
        }
    }

    $judulSafe = mysqli_real_escape_string($conn, $judul);
    $deskripsiSafe = mysqli_real_escape_string($conn, $deskripsi);
    $gambarSafe = mysqli_real_escape_string($conn, $gambar);

    // jalankan query update data ke mysql/phpmyadmin
    $query = "UPDATE portfolio_section SET
              judul = '$judulSafe',
              deskripsi = '$deskripsiSafe',
              gambar = '$gambarSafe'
              WHERE id = $id";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
function delete($id)
{
    global $conn;
    $idHapus = htmlspecialchars($id);

    // Ambil data gambar dari database
    $result = mysqli_query($conn, "SELECT * FROM portfolio_section WHERE id ='$id'");
    $about = mysqli_fetch_assoc($result);

    if ($about) {
        $pathGambar = __DIR__ . '/asset/img/' . $about['gambar'];
        if (!empty($about['gambar']) && file_exists($pathGambar) && is_file($pathGambar)) {
            unlink($pathGambar);
        }
    }

    mysqli_query($conn, "DELETE FROM portfolio_section WHERE id = '$id'");

    return mysqli_affected_rows($conn);
}
