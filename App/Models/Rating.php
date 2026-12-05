<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\DB\Connection;

class Rating extends Model
{
    protected static ?string $tableName = 'ratings';
    protected static ?array $fillable = ['story_id', 'score'];

    public ?int $id = null;
    public ?int $user_id = null;
    public int $story_id = 0;
    public int $score = 0;

    public function getStory(): ?Story
    {
        return $this->getOneRelated(Story::class, 'story_id');
    }

    public static function findByStoryAndUser(
        int $storyId,
        int $userId
    ): ?Rating
    {
        $ratings = self::getAll(
            'story_id = ? AND user_id = ?',
            [$storyId, $userId]
        );

        return $ratings[0] ?? null;
    }

    public static function saveUserRating(
        int $storyId,
        int $userId,
        int $score
    ): void
    {
        $sql = 'INSERT INTO ratings (story_id, user_id, score)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE score = ?';

        $stmt = Connection::getInstance()->prepare($sql);

        $stmt->execute([
            $storyId,
            $userId,
            $score,
            $score
        ]);
    }
}
