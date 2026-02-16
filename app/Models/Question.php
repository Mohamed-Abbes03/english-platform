<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'subject',
        'level',
        'question',
        'option_1',
        'option_2',
        'option_3',
        'correct_answer',
        'quiz_date'
    ];
}
