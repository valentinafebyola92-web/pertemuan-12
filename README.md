# Pertemuan 12: Pola MVC Sederhana Berbasis OOP

* **Nama:** Valentina Febyola Kurniawaty
* **NIM:** 24.24.033026
* **Program Studi:** Pendidikan Teknologi Informasi
* **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
* **Universitas:** Universitas Muhammadiyah Palangkaraya

---

## Ringkasan Proyek
Aplikasi katalog dan manajemen produk **Alat Tulis** berbasis **PHP OOP** dengan pola **MVC (Model–View–Controller)** sederhana dan custom `Router` untuk menangani rute `GET` dan `POST`. Proyek ini memuat **10 data awal produk alat tulis** serta fitur **CRUD** (daftar, tambah, ubah, dan hapus) dengan sanitasi keluaran menggunakan `htmlspecialchars()`.

---

## Struktur Folder
```text
pertemuan-12/
├── index.php
├── README.md
├── src/
│   ├── Core/
│   │   └── Router.php
│   ├── Models/
│   │   └── AlatTulis.php
│   └── Controllers/
│       ├── AlatTulisController.php
│       └── InfoController.php
└── views/
    ├── alat_tulis/
    │   └── index.php
    └── info/
        └── about.php
