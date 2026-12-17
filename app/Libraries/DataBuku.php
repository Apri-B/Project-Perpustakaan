<?php

namespace App\Libraries;

class DataBuku
{
    public static function semua(): array
    {
        $baris = [
            [1, 'Laskar Pelangi', 'Andrea Hirata', 'Fiksi', 3, 5, 2005, 'laskar-pelangi.png'],
            [2, 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Fiksi', 2, 3, 1980, 'bumi-manusia.png'],
            [3, 'Sapiens', 'Yuval Noah Harari', 'Sejarah', 4, 5, 2011, 'sapiens.png'],
            [4, 'Sejarah Indonesia Modern', 'M.C. Ricklefs', 'Sejarah', 0, 2, 1981, 'sejarah-indonesia.png'],
            [5, 'Clean Code', 'Robert C. Martin', 'Teknologi', 1, 3, 2008, 'clean-code.png'],
            [6, 'Algoritma dan Pemrograman', 'Rinaldi Munir', 'Teknologi', 2, 4, 2011, 'algoritma.png'],
            [7, 'Atomic Habits', 'James Clear', 'Pengembangan Diri', 5, 6, 2018, 'atomic-habits.png'],
            [8, 'Filosofi Teras', 'Henry Manampiring', 'Pengembangan Diri', 2, 3, 2018, 'filosofi-teras.png'],
        ];
        $kunci = ['id', 'judul', 'penulis', 'kategori', 'stok', 'total', 'tahun', 'cover'];

        return array_map(static function ($r) use ($kunci) {
            $b = array_combine($kunci, $r);
            $b['isbn'] = '978602000001' . $b['id'];
            $b['sinopsis'] = $b['id'] === 1
                ? 'Kisah sepuluh anak di sebuah desa di Belitung yang berjuang mendapatkan pendidikan di tengah keterbatasan. Novel ini mengikuti persahabatan, mimpi, dan perubahan yang dibawa oleh seorang guru.'
                : 'Sinopsis belum diisi.';

            return $b;
        }, $baris);
    }
}
