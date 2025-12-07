<?php

namespace App\Infrastructure\Helper;

use App\Core\Service\PasswordHasher\PasswordHasher;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

/**
 * Kelas ini implementasi dari PasswordHasher
 * dimana menggunakan password hasher dari symfony security
*/
class PasswordHasherSymfony implements PasswordHasher
{
    private PasswordHasherInterface $passwordHasher;

    /**
     * @param PasswordHasherInterface $passwordHasher
     */
    public function __construct(PasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function hash(string $plainPassword): string
    {
        return $this->passwordHasher->hash($plainPassword);
    }

    public function validate(string $plainPassword, string $actualPassword): bool
    {
       return $this->passwordHasher->verify($actualPassword,$plainPassword);
    }
}
