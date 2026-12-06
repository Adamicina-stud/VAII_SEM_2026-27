<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\AppUser;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(
        string $username,
        string $password
    ): ?IIdentity
    {
        $user = User::findByUsername($username);

        if ($user === null) {
            return null;
        }

        if (!password_verify($password, $user->password)) {
            return null;
        }

        return new UserIdentity(
            $user->id,
            $user->username,
            $user->role
        );
    }

    public function getUser(): AppUser
    {
        $identity = parent::getUser()->getIdentity();

        if (!$identity instanceof UserIdentity) {
            return new AppUser();
        }

        $user = User::getOne($identity->getId());

        if ($user === null) {
            return new AppUser();
        }

        return new AppUser(
            new UserIdentity(
                $user->id,
                $user->username,
                $user->role
            )
        );
    }
}