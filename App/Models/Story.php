<?php

namespace App\Models;

use Framework\Core\Model;

class Story extends Model
{
    protected static ?string $tableName = 'stories';

    protected static array $columnsMap = [
        'created_at' => 'createdAt'
    ];

    protected static ?array $fillable = [
        'title', 'author', 'content'
    ];

    public ?int $id = null;
    public string $title = '';
    public string $author = '';
    public string $content = '';
    public string $status = 'draft';
    public ?string $createdAt = null;
}
