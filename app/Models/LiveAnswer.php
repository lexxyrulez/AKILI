<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['question', 'choice', 'correct', 'points'])]
class LiveAnswer extends Model
{
    protected function casts(): array
    {
        return ['correct' => 'boolean'];
    }
}
