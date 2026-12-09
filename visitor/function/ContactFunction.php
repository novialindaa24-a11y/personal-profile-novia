<?php
include_once 'visitor/database/connection.php';

function tambah($contact)
{
    global $conn;

    $nama_pengirim  = mysqli_real_escape_string($conn, htmlspecialchars(trim($contact['nama_pengirim'] ?? '')));
    $email_pengirim = mysqli_real_escape_string($conn, htmlspecialchars(trim($contact['email_pengirim'] ?? '')));
    $subjek         = mysqli_real_escape_string($conn, htmlspecialchars(trim($contact['subjek'] ?? '')));
    $pesan          = mysqli_real_escape_string($conn, htmlspecialchars(trim($contact['pesan'] ?? '')));

    $query = "INSERT INTO contact_section (nama_pengirim, email_pengirim, subjek, pesan)
              VALUES ('$nama_pengirim', '$email_pengirim', '$subjek', '$pesan')";

    mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);
}
