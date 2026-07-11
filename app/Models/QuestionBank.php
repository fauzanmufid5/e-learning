<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    use HasFactory;

    protected $table = 'question_bank';

    protected $fillable = [
        'dosen_id', 'course_id', 'category', 'question',
        'type', 'options', 'answer', 'difficulty',
    ];

    protected $casts = [
        'options' => 'array',
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
