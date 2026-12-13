<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        // 1. Seed Users (1 Admin, 1 User Biasa)
        $this->db->table('users')->insertBatch([
            [
                'nama'       => 'Administrator Galeri',
                'npm'        => '0000000001',
                'alamat'     => 'Jl. Sastra Nusantara No. 1, Jakarta',
                'telp'       => '081234567890',
                'email'      => 'admin@galerinovelis.test',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'photo'      => 'default.png',
                'role'       => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama'       => 'Errin Pembaca',
                'npm'        => '2413020136',
                'alamat'     => 'Jl. Merdeka No. 45, Bandung',
                'telp'       => '081298765432',
                'email'      => 'user@galerinovelis.test',
                'password'   => password_hash('user123', PASSWORD_DEFAULT),
                'photo'      => 'default.png',
                'role'       => 'user',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // Ambil ID user yang baru dibuat
        $admin = $this->db->table('users')->where('email', 'admin@galerinovelis.test')->get()->getRow();
        $user  = $this->db->table('users')->where('email', 'user@galerinovelis.test')->get()->getRow();

        // 2. Seed Galleries (Novelis Terkenal)
        $this->db->table('galleries')->insertBatch([
            [
                'user_id'        => $admin->id,
                'nama_novelis'   => 'Pramoedya Ananta Toer',
                'negara'         => 'Indonesia',
                'karya_terkenal' => 'Bumi Manusia (Tetralogi Buru)',
                'biografi'       => 'Salah satu pengarang paling berpengaruh dalam sejarah sastra Indonesia yang karyanya diterjemahkan ke puluhan bahasa.',
                'gambar'         => 'default-novelis.png',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => $admin->id,
                'nama_novelis'   => 'Andrea Hirata',
                'negara'         => 'Indonesia',
                'karya_terkenal' => 'Laskar Pelangi',
                'biografi'       => 'Novelis asal Belitung yang dikenal lewat kisah inspiratif pendidikan dan persahabatan dalam Tetralogi Laskar Pelangi.',
                'gambar'         => 'default-novelis.png',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => $user->id,
                'nama_novelis'   => 'Tere Liye',
                'negara'         => 'Indonesia',
                'karya_terkenal' => 'Hujan, Pulang, Serial Bumi',
                'biografi'       => 'Penulis produktif Indonesia dengan berbagai genre mulai dari drama keluarga, petualangan fantasi, hingga romansa.',
                'gambar'         => 'default-novelis.png',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => $admin->id,
                'nama_novelis'   => 'Agatha Christie',
                'negara'         => 'Inggris',
                'karya_terkenal' => 'Murder on the Orient Express',
                'biografi'       => 'Ratu fiksi detektif dunia pencipta karakter Hercule Poirot dan Miss Marple dengan rekor penjualan buku terbanyak sepanjang masa.',
                'gambar'         => 'default-novelis.png',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => $user->id,
                'nama_novelis'   => 'Jane Austen',
                'negara'         => 'Inggris',
                'karya_terkenal' => 'Pride and Prejudice',
                'biografi'       => 'Novelis klasik Inggris yang terkenal dengan kritik sosialnya yang tajam dan romansa realistis pada era Regency.',
                'gambar'         => 'default-novelis.png',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
            [
                'user_id'        => $admin->id,
                'nama_novelis'   => 'Haruki Murakami',
                'negara'         => 'Jepang',
                'karya_terkenal' => 'Norwegian Wood, Kafka on the Shore',
                'biografi'       => 'Novelis kontemporer Jepang yang memadukan realisme magis, musik jazz, dan tema kesunyian modern.',
                'gambar'         => 'default-novelis.png',
                'created_at'     => $now,
                'updated_at'     => $now,
            ],
        ]);

        // 3. Seed Articles
        $this->db->table('articles')->insertBatch([
            [
                'user_id'    => $admin->id,
                'judul'      => 'Mengenal Tetralogi Buru Karya Pramoedya Ananta Toer',
                'slug'       => 'mengenal-tetralogi-buru-karya-pramoedya-ananta-toer',
                'kategori'   => 'Sejarah Sastra',
                'konten'     => "Tetralogi Buru merupakan empat novel sejarah karya Pramoedya Ananta Toer yang terdiri dari Bumi Manusia, Anak Semua Bangsa, Jejak Langkah, dan Rumah Kaca.\n\nKarya ini menggambarkan kebangkitan kesadaran nasional Indonesia pada awal abad ke-20 melalui sudut pandang Minke.",
                'gambar'     => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id'    => $user->id,
                'judul'      => 'Mengapa Novel Detektif Agatha Christie Tetap Populer?',
                'slug'       => 'mengapa-novel-detektif-agatha-christie-tetap-populer',
                'kategori'   => 'Ulasan Karya',
                'konten'     => "Lebih dari satu abad sejak debutnya, novel misteri karya Agatha Christie masih menjadi favorit pembaca di seluruh dunia.\n\nKunci utamanya terletak pada teka-teki yang adil bagi pembaca, karakter ikonik seperti Hercule Poirot, serta akhir cerita yang sulit ditebak.",
                'gambar'     => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'user_id'    => $admin->id,
                'judul'      => 'Jejak Realisme Magis dalam Karya Haruki Murakami',
                'slug'       => 'jejak-realisme-magis-dalam-karya-haruki-murakami',
                'kategori'   => 'Biografi',
                'konten'     => "Haruki Murakami dikenal lewat gaya bertutur yang tenang namun penuh unsur surealis.\n\nMelalui novel seperti Kafka on the Shore dan 1Q84, Murakami mengajak pembaca menyelami batas antara dunia nyata dan alam bawah sadar.",
                'gambar'     => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        // 4. Seed Contacts
        $this->db->table('contacts')->insertBatch([
            [
                'nama'       => 'Budi Santoso',
                'email'      => 'budi@example.com',
                'subjek'     => 'Usulan Penambahan Novelis',
                'pesan'      => 'Halo admin, bolehkah menambahkan biografi Chairil Anwar atau Mochtar Lubis di galeri?',
                'created_at' => $now,
            ],
            [
                'nama'       => 'Siti Aminah',
                'email'      => 'siti@example.com',
                'subjek'     => 'Apresiasi Website',
                'pesan'      => 'Informasinya sangat membantu untuk tugas resensi novel sastra!',
                'created_at' => $now,
            ],
        ]);
    }
}
