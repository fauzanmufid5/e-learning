<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RubricGrade extends Model
{
    protected $fillable = [
        'submission_id',
        'graded_by',
        'criteria',
        'score',
        'comment',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function grader()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }
}
