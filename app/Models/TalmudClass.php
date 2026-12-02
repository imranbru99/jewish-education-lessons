<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TalmudClass extends Model
{
    protected $table = 'talmud_classes';

    protected $fillable = ['class_name', 'text_name', 'teacher_name', 'taught_on', 'next_question', 'ready', 'plan'];

    protected $casts = ['taught_on' => 'date', 'ready' => 'boolean'];
}
