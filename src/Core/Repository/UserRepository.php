<?php

namespace App\Core\Repository;

use App\Core\Entity\User;
use App\Core\Exception\DataNotFoundException;

interface UserRepository
{
    /**
     * @param $id
     * @return User|null
     * @throws DataNotFoundException
     */
    public function getUser($id):User|null;
    /**
     * @param string $email
     * @return User|null
     * @throws DataNotFoundException
     */
    public function getUserByEmail(string $email):User|null;
    public function getUsers():array;
    public function create(User $user):User;
    public function delete($id):User;
    public function update(User $user):User;
}
