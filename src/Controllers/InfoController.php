<?php

declare(strict_types=1);

namespace App\Controllers;

class InfoController
{
    public function about(): void
    {
        $data = [
            'title' => 'Tentang Proyek & Identitas',
            'mataKuliah' => 'Pemrograman Berorientasi Objek (PBO)',
            'pertemuan' => 'Pertemuan 12 - Pola MVC Sederhana Berbasis OOP',
            'mahasiswa' => [
                'nama' => 'Rahmansyah',
                'nim' => '24.24.032255',
                'prodi' => 'Pendidikan Teknologi Informasi',
                'fakultas' => 'Fakultas Bahasa, Ilmu Pengetahuan, dan Teknologi',
                'universitas' => 'Universitas Muhammadiyah Palangkaraya',
            ],
        ];

        extract($data, EXTR_SKIP);
        $viewPath = dirname(__DIR__) . '/Views/info/about.php';
        $layoutPath = dirname(__DIR__) . '/Views/layout.php';

        require $layoutPath;
    }
}
