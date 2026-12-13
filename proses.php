
<?php

// Memastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Gunakan form untuk mengirim data.");
}

// Mengambil data dari form
$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

// Memeriksa tipe data
if (
    !is_string($nama) ||
    !is_string($email) ||
    !is_string($pesan)
) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// Membersihkan spasi
$nama = trim($nama);
$email = trim($email);
$pesan = trim($pesan);

// Menyiapkan validasi
$errors = [];

// Validasi nama
if ($nama === "" || mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama wajib diisi, maksimal 80 karakter.";
}

// Validasi email
if (
    $email === "" ||
    mb_strlen($email, "UTF-8") > 120 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false
) {
    $errors[] = "Email belum valid atau terlalu panjang.";
}

// Validasi pesan
if ($pesan === "" || mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan wajib diisi, maksimal 500 karakter.";
}

// Jika terdapat kesalahan
if ($errors) {
    http_response_code(422);
}

// Fungsi untuk mencegah XSS
function aman($data) {
    return htmlspecialchars(
        $data,
        ENT_QUOTES | ENT_SUBSTITUTE,
        "UTF-8"
    );
}

?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Buku Tamu</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<main>

    <?php if ($errors): ?>

        <h1>Periksa kembali isian</h1>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= aman($error) ?></li>
            <?php endforeach; ?>
        </ul>

    <?php else: ?>

        <h1>Data berhasil diterima</h1>

        <p>Nama: <?= aman($nama) ?></p>

        <p>Email: <?= aman($email) ?></p>

        <h2>Pesan</h2>

        <p class="pesan"><?= nl2br(aman($pesan)) ?></p>

        <p>Data hanya ditampilkan, tidak disimpan permanen.</p>

    <?php endif; ?>

    <a href="index.php">Kembali ke form</a>

</main>

</body>
</html>
