<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AwalSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('categories')->insertBatch([
            ['nama' => 'Fiksi'],
            ['nama' => 'Sejarah'],
            ['nama' => 'Teknologi'],
            ['nama' => 'Pengembangan Diri'],
        ]);

        $this->db->table('users')->insertBatch([
            [
                'nama'       => 'Admin Demo',
                'email'      => 'admin@perpus.test',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Anggota Demo',
                'email'      => 'anggota@perpus.test',
                'password'   => password_hash('password', PASSWORD_DEFAULT),
                'role'       => 'anggota',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ]);

        $buku = [
            [1, 'Laskar Pelangi', 'Andrea Hirata', 2005, 'laskar-pelangi.png', 3, 5],
            [1, 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 'bumi-manusia.png', 2, 3],
            [2, 'Sapiens', 'Yuval Noah Harari', 2011, 'sapiens.png', 4, 5],
            [2, 'Sejarah Indonesia Modern', 'M.C. Ricklefs', 1981, 'sejarah-indonesia.png', 0, 2],
            [3, 'Clean Code', 'Robert C. Martin', 2008, 'clean-code.png', 1, 3],
            [3, 'Algoritma dan Pemrograman', 'Rinaldi Munir', 2011, 'algoritma.png', 2, 4],
            [4, 'Atomic Habits', 'James Clear', 2018, 'atomic-habits.png', 5, 6],
            [4, 'Filosofi Teras', 'Henry Manampiring', 2018, 'filosofi-teras.png', 2, 3],
        ];

        $baris = [];
        foreach ($buku as $i => [$kat, $judul, $penulis, $tahun, $cover, $tersedia, $total]) {
            $baris[] = [
                'category_id'   => $kat,
                'judul'         => $judul,
                'penulis'       => $penulis,
                'isbn'          => '978602000001' . ($i + 1),
                'tahun'         => $tahun,
                'sinopsis'      => $i === 0
                    ? 'Kisah sepuluh anak di sebuah desa di Belitung yang berjuang mendapatkan pendidikan di tengah keterbatasan. Novel ini mengikuti persahabatan, mimpi, dan perubahan yang dibawa oleh seorang guru.'
                    : 'Sinopsis belum diisi.',
                'cover'         => $cover,
                'stok_total'    => $total,
                'stok_tersedia' => $tersedia,
            ];
        }

        $this->db->table('books')->insertBatch($baris);
    }
}
