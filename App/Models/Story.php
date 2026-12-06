<?php

namespace App\Models;

use Framework\Core\Model;

class Story extends Model
{
    protected static ?string $tableName = 'stories';

    protected static array $columnsMap = [
        'created_at' => 'createdAt',
        'user_id' => 'userId'
    ];

    protected static ?array $fillable = [
        'title', 'content'
    ];

    public ?int $id = null;
    public ?int $userId = null;
    public string $title = '';
    public string $author = '';
    public string $content = '';
    public string $status = 'draft';
    public ?string $createdAt = null;

    public function getRatings(): array
    {
        return $this->getAllRelated(Rating::class, 'story_id');
    }

    public function getAverageRating(): ?float
    {
        $ratings = $this->getRatings();
        if ($ratings === []) {
            return null;
        }
        return array_sum(array_map(fn(Rating $rating) => $rating->score, $ratings)) / count($ratings);
    }

    public function getAuthor(): ?User
    {
        if ($this->userId === null) {
            return null;
        }

        return User::getOne($this->userId);
    }

    public function getStatusLabel(): string
    {
        return match ($this->status) {
            'draft' => 'Koncept',
            'pending' => 'Čaká na schválenie',
            'published' => 'Publikovaný',
            'rejected' => 'Zamietnutý',
            default => 'Neznámy stav'
        };
    }
}
