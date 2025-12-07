<?php

namespace App\Infrastructure\Helper;

use App\Core\Service\PasswordHasher\PasswordHasher;
use App\Core\Service\PasswordHasher\PasswordHasherService;
use Symfony\Component\PasswordHasher\Hasher\PlaintextPasswordHasher;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

/**
 * Mempermudah mendapatkan instance passwordhasherService
*/
class PasswordHasherFactory
{
    public static function passwordHasherService(PasswordHasherInterface $passwordHasher)
    {
        $proxy = new PasswordHasherSymfony($passwordHasher);
        $hasher= new PasswordHasherService($proxy);

        return $hasher;
    }
}
