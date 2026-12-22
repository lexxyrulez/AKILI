<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['subject', 'topic', 'band', 'text', 'options', 'answer', 'explanation', 'key'])]
class Question extends Model
{
    protected function casts(): array
    {
        return ['options' => 'array', 'answer' => 'integer'];
    }

    /**
     * What a player may see before answering: never the answer.
     *
     * @return array{id: int, text: string, options: list<string>, topic: string}
     */
    public function forPlayer(): array
    {
        return ['id' => $this->id, 'text' => $this->text, 'options' => array_values($this->options), 'topic' => $this->topic];
    }
}
