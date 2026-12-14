<?php

declare(strict_types=1);

namespace App\Models;

class AlatTulis
{
    public function __construct(
        public int $id,
        public string $kode,
        public string $nama,
        public string $kategori,
        public int $harga,
        public int $stok,
    ) {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function all(): array
    {
        self::initSessionData();

        /** @var list<array<string, mixed>> $items */
        $items = $_SESSION['alat_tulis_items'];

        return array_values($items);
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(int $id): ?array
    {
        foreach (self::all() as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    public static function create(string $kode, string $nama, string $kategori, int $harga, int $stok): void
    {
        self::initSessionData();

        $nextId = (int) $_SESSION['alat_tulis_next_id'];
        $_SESSION['alat_tulis_items'][] = [
            'id'       => $nextId,
            'kode'     => trim($kode),
            'nama'     => trim($nama),
            'kategori' => trim($kategori),
            'harga'    => max(0, $harga),
            'stok'     => max(0, $stok),
        ];
        $_SESSION['alat_tulis_next_id'] = $nextId + 1;
    }

    public static function update(int $id, string $kode, string $nama, string $kategori, int $harga, int $stok): bool
    {
        self::initSessionData();

        foreach ($_SESSION['alat_tulis_items'] as &$item) {
            if ((int) $item['id'] === $id) {
                $item['kode']     = trim($kode);
                $item['nama']     = trim($nama);
                $item['kategori'] = trim($kategori);
                $item['harga']    = max(0, $harga);
                $item['stok']     = max(0, $stok);
                unset($item);
                return true;
            }
        }
        unset($item);

        return false;
    }

    public static function delete(int $id): bool
    {
        self::initSessionData();

        $sebelum = count($_SESSION['alat_tulis_items']);
        $_SESSION['alat_tulis_items'] = array_values(array_filter(
            $_SESSION['alat_tulis_items'],
            static fn(array $item): bool => (int) $item['id'] !== $id
        ));

        return count($_SESSION['alat_tulis_items']) < $sebelum;
    }

    private static function initSessionData(): void
    {
        if (isset($_SESSION['alat_tulis_items'])) {
            return;
        }

        $_SESSION['alat_tulis_items'] = [
            ['id' => 1,  'kode' => 'ATK-01', 'nama' => 'Pulpen Gel Hitam 0.5mm',   'kategori' => 'Menulis',     'harga' => 4500,  'stok' => 50],
            ['id' => 2,  'kode' => 'ATK-02', 'nama' => 'Pensil Kayu HB',           'kategori' => 'Menulis',     'harga' => 3000,  'stok' => 80],
            ['id' => 3,  'kode' => 'ATK-03', 'nama' => 'Penghapus Karet Putih',    'kategori' => 'Koreksi',     'harga' => 2500,  'stok' => 65],
            ['id' => 4,  'kode' => 'ATK-04', 'nama' => 'Penggaris Plastik 30 cm',  'kategori' => 'Mengukur',    'harga' => 5000,  'stok' => 40],
            ['id' => 5,  'kode' => 'ATK-05', 'nama' => 'Buku Tulis Sinar 38 Lembar','kategori' => 'Kertas',     'harga' => 6000,  'stok' => 75],
            ['id' => 6,  'kode' => 'ATK-06', 'nama' => 'Spidol Boardmarker Hitam', 'kategori' => 'Menulis',     'harga' => 12000, 'stok' => 30],
            ['id' => 7,  'kode' => 'ATK-07', 'nama' => 'Stabilo Highlighter Kuning','kategori' => 'Menandai',   'harga' => 9500,  'stok' => 35],
            ['id' => 8,  'kode' => 'ATK-08', 'nama' => 'Rautan Pensil Meja',       'kategori' => 'Perlengkapan','harga' => 7500,  'stok' => 25],
            ['id' => 9,  'kode' => 'ATK-09', 'nama' => 'Correction Tape 5m x 5mm', 'kategori' => 'Koreksi',     'harga' => 11000, 'stok' => 28],
            ['id' => 10, 'kode' => 'ATK-10', 'nama' => 'Map Folder Plastik Folio', 'kategori' => 'Arsip',       'harga' => 4000,  'stok' => 60],
        ];
        $_SESSION['alat_tulis_next_id'] = 11;
    }
}
