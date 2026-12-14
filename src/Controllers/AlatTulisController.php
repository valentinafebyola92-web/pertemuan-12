<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\AlatTulis;

class AlatTulisController
{
    public function index(): void
    {
        $items = AlatTulis::all();
        $editItem = null;

        if (isset($_GET['edit'])) {
            $editId = (int) $_GET['edit'];
            if ($editId > 0) {
                $editItem = AlatTulis::find($editId);
            }
        }

        $pesan = isset($_SESSION['flash_pesan']) ? (string) $_SESSION['flash_pesan'] : '';
        $error = isset($_SESSION['flash_error']) ? (string) $_SESSION['flash_error'] : '';
        unset($_SESSION['flash_pesan'], $_SESSION['flash_error']);

        require __DIR__ . '/../../views/alat_tulis/index.php';
    }

    public function store(): void
    {
        $kode = trim((string) ($_POST['kode'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? ''));
        $harga = (int) ($_POST['harga'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($kode === '' || $nama === '' || $kategori === '') {
            $_SESSION['flash_error'] = 'Kode, nama, dan kategori alat tulis wajib diisi.';
            $this->redirect('/');
        }

        AlatTulis::create($kode, $nama, $kategori, $harga, $stok);
        $_SESSION['flash_pesan'] = 'Produk alat tulis berhasil ditambahkan.';
        $this->redirect('/');
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $kode = trim((string) ($_POST['kode'] ?? ''));
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $kategori = trim((string) ($_POST['kategori'] ?? ''));
        $harga = (int) ($_POST['harga'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($id <= 0 || $kode === '' || $nama === '' || $kategori === '') {
            $_SESSION['flash_error'] = 'Data ubah alat tulis tidak lengkap.';
            $this->redirect('/');
        }

        if (AlatTulis::update($id, $kode, $nama, $kategori, $harga, $stok)) {
            $_SESSION['flash_pesan'] = 'Produk alat tulis berhasil diperbarui.';
        } else {
            $_SESSION['flash_error'] = 'Data alat tulis tidak ditemukan.';
        }

        $this->redirect('/');
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);

        if ($id > 0 && AlatTulis::delete($id)) {
            $_SESSION['flash_pesan'] = 'Produk alat tulis berhasil dihapus.';
        } else {
            $_SESSION['flash_error'] = 'Gagal menghapus data alat tulis.';
        }

        $this->redirect('/');
    }

    private function redirect(string $route): void
    {
        header('Location: index.php?route=' . urlencode($route));
        exit;
    }
}
