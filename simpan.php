<?php

include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: tambah.php");
    exit;
}

$id       = $_POST["id"];
$name     = $_POST["name"];
$username = $_POST["username"];
$email    = $_POST["email"];
$street   = $_POST["street"];
$suite    = $_POST["suite"];
$city     = $_POST["city"];
$zipcode  = $_POST["zipcode"];


/* Cek apakah ID sudah digunakan */

$cek = mysqli_prepare(
    $koneksi,
    "SELECT id FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($cek, "i", $id);

mysqli_stmt_execute($cek);

$result = mysqli_stmt_get_result($cek);

if (mysqli_num_rows($result) > 0) {

    echo "<script>
        alert('ID sudah digunakan. Silakan gunakan ID lain.');
        window.location.href='tambah.php';
    </script>";

    exit;
}


/* Simpan data */

$sql = "INSERT INTO users
        (id, name, username, email, street, suite, city, zipcode)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "isssssss",
    $id,
    $name,
    $username,
    $email,
    $street,
    $suite,
    $city,
    $zipcode
);


if (mysqli_stmt_execute($stmt)) {

    echo "<script>

        alert('Data berhasil ditambahkan!');

        window.location.href='index.html';

    </script>";

} else {

    echo "Gagal menyimpan data: " . mysqli_error($koneksi);

}

?>