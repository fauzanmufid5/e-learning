<?php

namespace Database\Seeders;

use App\Models\QuestionBank;
use App\Models\Course;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuestionBankSeeder extends Seeder
{
    public function run(): void
    {
        $dosen = User::where('email', 'andi@e-learning.test')->first();
        $course = Course::where('code', 'IF101')->first();

        $soal = [
            [
                'category' => 'HTML Dasar',
                'question' => 'Apa kepanjangan dari HTML?',
                'options' => ['HyperText Markup Language', 'HyperTransfer Markup Language', 'Home Tool Markup Language', 'HyperText Machine Language'],
                'answer' => 'HyperText Markup Language',
                'difficulty' => 'mudah',
            ],
            [
                'category' => 'HTML Dasar',
                'question' => 'Tag HTML mana yang digunakan untuk membuat heading terbesar?',
                'options' => ['<h1>', '<h6>', '<heading>', '<head>'],
                'answer' => '<h1>',
                'difficulty' => 'mudah',
            ],
            [
                'category' => 'CSS',
                'question' => 'Property CSS yang digunakan untuk mengubah warna teks adalah?',
                'options' => ['text-color', 'font-color', 'color', 'foreground-color'],
                'answer' => 'color',
                'difficulty' => 'mudah',
            ],
            [
                'category' => 'CSS',
                'question' => 'Cara menulis CSS selector untuk class adalah?',
                'options' => ['#nama', '.nama', 'nama', '@nama'],
                'answer' => '.nama',
                'difficulty' => 'sedang',
            ],
            [
                'category' => 'JavaScript',
                'question' => 'Fungsi JavaScript untuk menampilkan pesan di console adalah?',
                'options' => ['console.print()', 'console.log()', 'console.write()', 'print()'],
                'answer' => 'console.log()',
                'difficulty' => 'sedang',
            ],
            [
                'category' => 'JavaScript',
                'question' => 'Keyword yang digunakan untuk mendeklarasikan variabel yang tidak bisa diubah nilainya?',
                'options' => ['var', 'let', 'const', 'static'],
                'answer' => 'const',
                'difficulty' => 'sedang',
            ],
        ];

        foreach ($soal as $item) {
            QuestionBank::create(array_merge($item, [
                'dosen_id' => $dosen->id,
                'course_id' => $course->id,
                'type' => 'multiple_choice',
            ]));
        }
    }
}
