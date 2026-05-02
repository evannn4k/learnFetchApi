<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            [
                'title' => 'Laskar Pelangi',
                'publisher' => 'Bentang Pustaka',
                'author' => 'Andrea Hirata',
                'language' => 'Indonesia',
                'stock' => 10,
                'category' => 'Novel',
                'publication_year' => '2005-01-01',
                'description' => 'Kisah inspiratif anak-anak Belitung.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Bumi',
                'publisher' => 'Gramedia',
                'author' => 'Tere Liye',
                'language' => 'Indonesia',
                'stock' => 8,
                'category' => 'Fantasi',
                'publication_year' => '2014-01-01',
                'description' => 'Petualangan dunia paralel.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Atomic Habits',
                'publisher' => 'Penguin',
                'author' => 'James Clear',
                'language' => 'English',
                'stock' => 5,
                'category' => 'Self Development',
                'publication_year' => '2018-01-01',
                'description' => 'Cara membangun kebiasaan baik.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Rich Dad Poor Dad',
                'publisher' => 'Plata Publishing',
                'author' => 'Robert Kiyosaki',
                'language' => 'English',
                'stock' => 7,
                'category' => 'Finance',
                'publication_year' => '1997-01-01',
                'description' => 'Edukasi keuangan dasar.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Harry Potter',
                'publisher' => 'Bloomsbury',
                'author' => 'J.K. Rowling',
                'language' => 'English',
                'stock' => 12,
                'category' => 'Fantasy',
                'publication_year' => '1997-01-01',
                'description' => 'Dunia sihir Hogwarts.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Negeri 5 Menara',
                'publisher' => 'Gramedia',
                'author' => 'Ahmad Fuadi',
                'language' => 'Indonesia',
                'stock' => 6,
                'category' => 'Novel',
                'publication_year' => '2009-01-01',
                'description' => 'Perjuangan santri meraih mimpi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Sapiens',
                'publisher' => 'Harper',
                'author' => 'Yuval Noah Harari',
                'language' => 'English',
                'stock' => 4,
                'category' => 'History',
                'publication_year' => '2011-01-01',
                'description' => 'Sejarah umat manusia.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Filosofi Teras',
                'publisher' => 'Kompas',
                'author' => 'Henry Manampiring',
                'language' => 'Indonesia',
                'stock' => 9,
                'category' => 'Self Development',
                'publication_year' => '2018-01-01',
                'description' => 'Stoikisme dalam kehidupan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'The Alchemist',
                'publisher' => 'HarperOne',
                'author' => 'Paulo Coelho',
                'language' => 'English',
                'stock' => 11,
                'category' => 'Novel',
                'publication_year' => '1988-01-01',
                'description' => 'Perjalanan mencari makna hidup.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Deep Work',
                'publisher' => 'Grand Central',
                'author' => 'Cal Newport',
                'language' => 'English',
                'stock' => 5,
                'category' => 'Productivity',
                'publication_year' => '2016-01-01',
                'description' => 'Fokus kerja tanpa distraksi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
