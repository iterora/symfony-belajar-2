<?php

namespace App\Infrastructure\Repository;

use App\Core\Entity\User;
use App\Core\Exception\DataNotFoundException;
use App\Core\Repository\UserRepository;

class UserRepositoryImpl implements UserRepository
{

    public function getUser($id): User|null
    {
        // TODO: Implement getUser() method.
    }

    public function getUserByEmail(string $email): User|null
    {
        throw new DataNotFoundException();
    }

    public function getUsers(): array
    {
        // TODO: Implement getUsers() method.
    }

    public function create(User $user): User
    {
        // TODO: Implement create() method.
    }

    public function delete($id): User
    {
        // TODO: Implement delete() method.
    }

    public function update(User $user): User
    {
        // TODO: Implement update() method.
    }
}
