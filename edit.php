<?php

include "koneksi.php";

/*
|--------------------------------------------------------------------------
| PROSES UPDATE DATA
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id       = $_POST["id"];
    $name     = $_POST["name"];
    $username = $_POST["username"];
    $email    = $_POST["email"];
    $street   = $_POST["street"];
    $suite    = $_POST["suite"];
    $city     = $_POST["city"];
    $zipcode  = $_POST["zipcode"];

    $sql = "UPDATE users SET
            name = ?,
            username = ?,
            email = ?,
            street = ?,
            suite = ?,
            city = ?,
            zipcode = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssi",
        $name,
        $username,
        $email,
        $street,
        $suite,
        $city,
        $zipcode,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {

        echo "<script>
                alert('Data berhasil diubah!');
                window.location.href='index.html';
              </script>";

        exit;

    } else {

        die("Gagal mengubah data: " . mysqli_error($koneksi));

    }
}


/*
|--------------------------------------------------------------------------
| MENGAMBIL DATA BERDASARKAN ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET["id"])) {

    die("ID data tidak ditemukan.");

}

$id = $_GET["id"];

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {

    die("Data dengan ID tersebut tidak ditemukan.");

}

$data = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Data User</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .button {
            margin-top: 20px;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .simpan {
            background: #0d6efd;
            color: white;
        }

        .kembali {
            background: #6c757d;
            color: white;
            margin-left: 5px;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>Edit Data User</h2>

    <form method="POST" action="edit.php">

        <input
            type="hidden"
            name="id"
            value="<?= htmlspecialchars($data['id']) ?>"
        >

        <label>ID</label>

        <input
            type="text"
            value="<?= htmlspecialchars($data['id']) ?>"
            disabled
        >

        <label>Nama</label>

        <input
            type="text"
            name="name"
            value="<?= htmlspecialchars($data['name']) ?>"
            required
        >

        <label>Username</label>

        <input
            type="text"
            name="username"
            value="<?= htmlspecialchars($data['username']) ?>"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($data['email']) ?>"
            required
        >

        <label>Jalan</label>

        <input
            type="text"
            name="street"
            value="<?= htmlspecialchars($data['street']) ?>"
            required
        >

        <label>Suite</label>

        <input
            type="text"
            name="suite"
            value="<?= htmlspecialchars($data['suite']) ?>"
            required
        >

        <label>Kota</label>

        <input
            type="text"
            name="city"
            value="<?= htmlspecialchars($data['city']) ?>"
            required
        >

        <label>Kode Pos</label>

        <input
            type="text"
            name="zipcode"
            value="<?= htmlspecialchars($data['zipcode']) ?>"
            required
        >

        <div class="button">

            <button
                type="submit"
                class="simpan">
                Simpan Perubahan
            </button>

            <button
                type="button"
                class="kembali"
                onclick="window.location.href='index.html'">
                Kembali
            </button>

        </div>

    </form>

</div>

</body>

</html>