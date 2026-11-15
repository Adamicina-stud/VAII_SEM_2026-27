<?php

namespace App\Models;

use Framework\Core\Model;

class Rating extends Model
{
    protected static ?string $tableName = 'ratings';
    protected static ?array $fillable = ['story_id', 'score'];

    public ?int $id = null;
    public int $story_id = 0;
    public int $score = 0;

    public function getStory(): ?Story
    {
        return $this->getOneRelated(Story::class, 'story_id');
    }
}
