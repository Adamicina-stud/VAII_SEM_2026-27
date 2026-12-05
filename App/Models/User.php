<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'users';

    protected static array $columnsMap = [
        'created_at' => 'createdAt'
    ];

    protected static ?array $fillable = [
        'username', 'email'
    ];

    public ?int $id = null;
    public string $username = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'user';
    public ?string $createdAt = null;

    public static function findByUsername(string $username): ?User
    {
        $users = self::getAll('username = ?', [$username]);

        return $users[0] ?? null;
    }

    public static function findByEmail(string $email): ?User
    {
        $users = self::getAll('email = ?', [$email]);

        return $users[0] ?? null;
    }
}