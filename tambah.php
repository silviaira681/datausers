<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Data User</title>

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
            background: #198754;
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

    <h2>Tambah Data User</h2>

    <form action="simpan.php" method="POST">

        <label>ID</label>
        <input type="number" name="id" required>

        <label>Nama</label>
        <input type="text" name="name" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Jalan</label>
        <input type="text" name="street" required>

        <label>Suite</label>
        <input type="text" name="suite" required>

        <label>Kota</label>
        <input type="text" name="city" required>

        <label>Kode Pos</label>
        <input type="text" name="zipcode" required>

        <div class="button">

            <button type="submit" class="simpan">
                Simpan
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