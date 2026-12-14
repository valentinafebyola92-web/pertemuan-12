<?php

declare(strict_types=1);

namespace App\Controllers;

class InfoController
{
    public function about(): void
    {
        $mahasiswa = [
            'nama'       => 'Valentina Febyola Kurniawaty',
            'nim'        => '24.24.033026',
            'prodi'      => 'Pendidikan Teknologi Informasi',
            'fakultas'   => 'Fakultas Bahasa Ilmu Pengetahuan dan Teknologi',
            'universitas'=> 'Universitas Muhammadiyah Palangkaraya',
        ];

        require __DIR__ . '/../../views/info/about.php';
    }
}
