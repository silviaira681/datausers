<?php

include "koneksi.php";

$url = "https://jsonplaceholder.typicode.com/users";

$json = file_get_contents($url);

if ($json === false) {
    die("Gagal mengambil data dari JSONPlaceholder.");
}

$data = json_decode($json, true);

if ($data === null) {
    die("Data JSON tidak valid.");
}

foreach ($data as $user) {

    $id = (int) $user['id'];

    $name = mysqli_real_escape_string(
        $conn,
        $user['name']
    );

    $username = mysqli_real_escape_string(
        $conn,
        $user['username']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $user['email']
    );

    $street = mysqli_real_escape_string(
        $conn,
        $user['address']['street']
    );

    $suite = mysqli_real_escape_string(
        $conn,
        $user['address']['suite']
    );

    $city = mysqli_real_escape_string(
        $conn,
        $user['address']['city']
    );

    $zipcode = mysqli_real_escape_string(
        $conn,
        $user['address']['zipcode']
    );


    $sql = "
        INSERT INTO users
        (
            id,
            name,
            username,
            email,
            street,
            suite,
            city,
            zipcode
        )
        VALUES
        (
            '$id',
            '$name',
            '$username',
            '$email',
            '$street',
            '$suite',
            '$city',
            '$zipcode'
        )
        ON DUPLICATE KEY UPDATE
            name = '$name',
            username = '$username',
            email = '$email',
            street = '$street',
            suite = '$suite',
            city = '$city',
            zipcode = '$zipcode'
    ";

    mysqli_query($conn, $sql);
}

echo "Berhasil memasukkan 10 data users.";

?>