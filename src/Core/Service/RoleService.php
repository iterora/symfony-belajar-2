<?php

namespace App\Core\Service;

use App\Core\Entity\Role;
use App\Core\Exception\DataNotFoundException;
use App\Core\Repository\RoleRepository;

class RoleService
{
    private RoleRepository $repository;

    public function __construct(RoleRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getRoles()
    {
        return $this->repository->getRoles();
    }

    /**
     * @throws DataNotFoundException
     */
    public function create(string $name)
    {
        $this->repository->getRoleByName($name);

        $role = new Role();
        $role->setName($name);

        $this->repository->create($role);
    }
}
