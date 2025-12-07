<?php

namespace App\Core\Service;

use App\Core\Repository\UserRepository;
use Psr\Log\LoggerInterface;

class UserSecurityService
{
    private UserRepository $repository;
    private LoggerInterface $logger;

    public function __construct(UserRepository $repository, LoggerInterface $logger)
    {
        $this->repository = $repository;
        $this->logger = $logger;
    }


}
