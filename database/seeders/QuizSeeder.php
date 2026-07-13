<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $quiz = Quiz::create([
            'course_id' => 1,
            'title' => 'Quiz 1: HTML Dasar',
            'description' => 'Quiz untuk menguji pemahaman dasar HTML',
            'duration' => 30,
            'start_time' => now(),
            'end_time' => now()->addDays(30),
            'max_score' => 100,
            'is_active' => true,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'question' => 'Apa kepanjangan dari HTML?',
            'options' => json_encode([
                'HyperText Markup Language',
                'HighText Machine Language',
                'HyperText Machine Language',
                'HyperTool Markup Language',
            ]),
            'answer' => 'HyperText Markup Language',
            'score' => 20,
            'order' => 1,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'question' => 'Tag HTML mana yang digunakan untuk membuat heading terbesar?',
            'options' => json_encode([
                '<h1>',
                '<h6>',
                '<heading>',
                '<head>',
            ]),
            'answer' => '<h1>',
            'score' => 20,
            'order' => 2,
        ]);

        Question::create([
            'quiz_id' => $quiz->id,
            'type' => 'multiple_choice',
            'question' => 'Atribut mana yang digunakan untuk menambahkan link di HTML?',
            'options' => json_encode([
                'href',
                'src',
                'link',
                'url',
            ]),
            'answer' => 'href',
            'score' => 20,
            'order' => 3,
        ]);
    }
}
