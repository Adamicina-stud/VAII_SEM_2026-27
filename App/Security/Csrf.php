<?php

namespace App\Security;

use Framework\Http\Request;
use Framework\Http\HttpException;

class Csrf
{
    private const SESSION_KEY = 'app_csrf_token';

    public static function token(): string
    {
        $token = $_SESSION[self::SESSION_KEY] ?? null;

        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            $_SESSION[self::SESSION_KEY] = $token;
        }

        return $token;
    }

    public static function isValid(Request $request): bool
    {
        $expected = $_SESSION[self::SESSION_KEY] ?? null;
        $submitted = $request->post('csrf_token');

        return $request->isPost()
            && is_string($expected)
            && $expected !== ''
            && is_string($submitted)
            && hash_equals($expected, $submitted);
    }

    public static function verify(Request $request): void
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        if (!self::isValid($request)) {
            throw new HttpException(403);
        }
    }

    public static function rotate(): void
    {
        $_SESSION[self::SESSION_KEY] =
            bin2hex(random_bytes(32));
    }
}