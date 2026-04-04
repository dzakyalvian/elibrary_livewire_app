<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat User Admin
        User::create([
            'name' => 'Admin Test',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
        ]);

        // Buat User Biasa
        User::create([
            'name' => 'User Test',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user1234'),
            'role' => 'user',
        ]);

        // Buat Sample Buku
        $books = [
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'penerbit' => 'Bentang Pustaka', 'tahun_terbit' => 2005, 'stok' => 5, 'kategori' => 'Fiksi'],
            ['judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'penerbit' => 'Hasta Mitra', 'tahun_terbit' => 1980, 'stok' => 3, 'kategori' => 'Fiksi'],
            ['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'penerbit' => 'Kompas', 'tahun_terbit' => 2018, 'stok' => 4, 'kategori' => 'Non-Fiksi'],
            ['judul' => 'Atomic Habits', 'penulis' => 'James Clear', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2018, 'stok' => 6, 'kategori' => 'Self-Help'],
            ['judul' => 'Sapiens', 'penulis' => 'Yuval Noah Harari', 'penerbit' => 'Kepustakaan Populer', 'tahun_terbit' => 2011, 'stok' => 2, 'kategori' => 'Sejarah'],
            ['judul' => 'Dilan 1990', 'penulis' => 'Pidi Baiq', 'penerbit' => 'Pastel Books', 'tahun_terbit' => 2014, 'stok' => 4, 'kategori' => 'Fiksi'],
            ['judul' => 'Rich Dad Poor Dad', 'penulis' => 'Robert Kiyosaki', 'penerbit' => 'Gramedia', 'tahun_terbit' => 1997, 'stok' => 3, 'kategori' => 'Bisnis'],
            ['judul' => 'The Lean Startup', 'penulis' => 'Eric Ries', 'penerbit' => 'Crown Business', 'tahun_terbit' => 2011, 'stok' => 2, 'kategori' => 'Bisnis'],
            ['judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'penerbit' => 'Gramedia', 'tahun_terbit' => 2009, 'stok' => 5, 'kategori' => 'Fiksi'],
            ['judul' => 'Ayat-Ayat Cinta', 'penulis' => 'Habiburrahman El Shirazy', 'penerbit' => 'Republika', 'tahun_terbit' => 2004, 'stok' => 4, 'kategori' => 'Fiksi'],
            ['judul' => 'Thinking, Fast and Slow', 'penulis' => 'Daniel Kahneman', 'penerbit' => 'Farrar, Straus and Giroux', 'tahun_terbit' => 2011, 'stok' => 3, 'kategori' => 'Psikologi'],
            ['judul' => 'Man’s Search for Meaning', 'penulis' => 'Viktor E. Frankl', 'penerbit' => 'Beacon Press', 'tahun_terbit' => 1946, 'stok' => 2, 'kategori' => 'Self-Help'],
            ['judul' => 'The Innovators', 'penulis' => 'Walter Isaacson', 'penerbit' => 'Simon & Schuster', 'tahun_terbit' => 2014, 'stok' => 3, 'kategori' => 'Sejarah'],
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}

