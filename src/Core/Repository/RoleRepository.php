<?php

namespace App\Core\Repository;

use App\Core\Entity\Role;
use App\Core\Exception\DataNotFoundException;

interface RoleRepository
{
    public function create(Role $role):Role;
    public function getRoles():array;

    /**
     * @param string $name
     * @return Role
     * @throws DataNotFoundException
     */
    public function getRoleByName(string $name):Role;
}
