<?php

include "koneksi.php";

if (!isset($_GET["id"])) {

    echo "<script>
            alert('ID data tidak ditemukan.');
            window.location.href='index.html';
          </script>";

    exit;
}

$id = $_GET["id"];


/*
|--------------------------------------------------------------------------
| CEK DATA
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT id FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {

    echo "<script>
            alert('Data tidak ditemukan.');
            window.location.href='index.html';
          </script>";

    exit;
}


/*
|--------------------------------------------------------------------------
| HAPUS DATA
|--------------------------------------------------------------------------
*/

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    echo "<script>
            alert('Data berhasil dihapus!');
            window.location.href='index.html';
          </script>";

} else {

    echo "<script>
            alert('Data gagal dihapus.');
            window.location.href='index.html';
          </script>";

}

?>