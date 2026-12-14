<?php
/** @var array<string, string> $mahasiswa */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Info Proyek - MVC Pertemuan 12</title>
</head>
<body>
    <h1>Informasi Proyek MVC (Pertemuan 12)</h1>
    <p><a href="index.php?route=/">Kembali ke Daftar Alat Tulis</a></p>

    <ul>
        <li><strong>Nama:</strong> <?= htmlspecialchars($mahasiswa['nama'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>NIM:</strong> <?= htmlspecialchars($mahasiswa['nim'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Program Studi:</strong> <?= htmlspecialchars($mahasiswa['prodi'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Fakultas:</strong> <?= htmlspecialchars($mahasiswa['fakultas'], ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Universitas:</strong> <?= htmlspecialchars($mahasiswa['universitas'], ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
</body>
</html>
