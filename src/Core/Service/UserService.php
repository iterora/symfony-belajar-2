<?php

namespace App\Core\Service;

use App\Core\Entity\User;
use App\Core\Exception\DataNotFoundException;
use App\Core\Exception\EmailAlreadyUsedException;
use App\Core\Exception\NotStrongPasswordException;
use App\Core\Repository\UserRepository;
use App\Core\Service\PasswordHasher\PasswordHasherService;
use Psr\Log\LoggerInterface;

class UserService
{
    private UserRepository $repository;
    private LoggerInterface $logger;

    public function __construct(UserRepository $repository,LoggerInterface $logger)
    {
        $this->repository = $repository;
        $this->logger     = $logger;
    }

    /**
     * @throws NotStrongPasswordException
     * @throws EmailAlreadyUsedException
     */
    public function register(User $user, PasswordHasherService $passwordHasher)
    {
        try {
//            $user = $this->repository->getUserByEmail($user->getEmail());

            // hash password
            $passwordHasher->hashPassword($user->getPassword());

            $user->setBanned(false);

            // save data to database
            $this->logger->info("success create new user",['user'=>$user->getEmail()]);

        }catch (DataNotFoundException $exception){

            throw new EmailAlreadyUsedException("email {$user->getEmail()} already used");
        }

    }

    public function getUsers()
    {
        return $this->repository->getUsers();
    }
}
