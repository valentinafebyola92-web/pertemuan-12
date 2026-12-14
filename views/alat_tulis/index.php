<?php
/** @var list<array<string, mixed>> $items */
/** @var array<string, mixed>|null $editItem */
/** @var string $pesan */
/** @var string $error */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Alat Tulis - MVC Pertemuan 12</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 960px; margin: 24px auto; padding: 0 16px; }
        nav { margin-bottom: 16px; }
        nav a { margin-right: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px 10px; text-align: left; }
        th { background: #f4f4f4; }
        .form-group { margin-bottom: 10px; }
        label { display: block; font-weight: bold; margin-bottom: 4px; }
        input { padding: 6px 8px; width: 100%; max-width: 340px; }
        button { padding: 6px 12px; cursor: pointer; }
        .alert-ok { background: #d4edda; color: #155724; padding: 10px; margin-bottom: 12px; }
        .alert-err { background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 12px; }
        .inline { display: inline; }
    </style>
</head>
<body>
    <h1>Manajemen Produk Alat Tulis (MVC Pertemuan 12)</h1>
    <nav>
        <a href="index.php?route=/">Daftar &amp; Form Alat Tulis</a>
        <a href="index.php?route=/about">Info Mahasiswa &amp; Arsitektur MVC</a>
    </nav>

    <?php if ($pesan !== ''): ?>
        <div class="alert-ok"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="alert-err"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <h2><?= $editItem !== null ? 'Ubah Produk Alat Tulis' : 'Tambah Produk Alat Tulis' ?></h2>
    <form method="POST" action="index.php?route=<?= $editItem !== null ? '/alat-tulis/update' : '/alat-tulis/store' ?>">
        <?php if ($editItem !== null): ?>
            <input type="hidden" name="id" value="<?= htmlspecialchars((string) $editItem['id'], ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="kode">Kode Produk</label>
            <input type="text" id="kode" name="kode" required
                   value="<?= htmlspecialchars((string) ($editItem['kode'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="nama">Nama Alat Tulis</label>
            <input type="text" id="nama" name="nama" required
                   value="<?= htmlspecialchars((string) ($editItem['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="kategori">Kategori</label>
            <input type="text" id="kategori" name="kategori" required
                   value="<?= htmlspecialchars((string) ($editItem['kategori'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" required
                   value="<?= htmlspecialchars((string) ($editItem['harga'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required
                   value="<?= htmlspecialchars((string) ($editItem['stok'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
        </div>

        <button type="submit"><?= $editItem !== null ? 'Simpan Perubahan' : 'Tambah Produk' ?></button>
        <?php if ($editItem !== null): ?>
            <a href="index.php?route=/">Batal</a>
        <?php endif; ?>
    </form>

    <h2>Daftar Produk Alat Tulis (<?= htmlspecialchars((string) count($items), ENT_QUOTES, 'UTF-8') ?> Item)</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Alat Tulis</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($items === []): ?>
                <tr><td colspan="7">Belum ada data alat tulis.</td></tr>
            <?php else: ?>
                <?php foreach ($items as $i => $row): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) ($i + 1), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['kode'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['kategori'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>Rp<?= htmlspecialchars(number_format((int) $row['harga'], 0, ',', '.'), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $row['stok'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <a href="index.php?route=/&amp;edit=<?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?>">Ubah</a>
                            <form class="inline" method="POST" action="index.php?route=/alat-tulis/delete"
                                  onsubmit="return confirm('Hapus produk alat tulis ini?');">
                                <input type="hidden" name="id" value="<?= htmlspecialchars((string) $row['id'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
