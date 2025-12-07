<?php

namespace App\Core\Service\PasswordHasher;

use App\Core\Exception\NotStrongPasswordException;

/**
 * Kamu perlu implement PasswordHasher terlebih dahulu
 * bebas bagaimana kamu encrypt/hash password seperti apa
 *
**/
class PasswordHasherService
{
    protected PasswordHasher $passwordHasher;

    public function __construct(PasswordHasher $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    /**
     * @throws NotStrongPasswordException
     */
    private function strongPasswordChecker(string $plain)
    {
        // group huruf a-z dan A-Z dan 0-9 dan 8 atau lebih karakter
        $patternRegex = "/[a-zA-Z0-9]{8,}/";

        $result = preg_match($patternRegex,$plain);

        if ($result == false){
            throw new NotStrongPasswordException(
                "password must be at least 8 character with uppercase letter and number");
        }
    }

    /**
     * @throws NotStrongPasswordException
     */
    public function hashPassword(string $plain)
    {
        $this->strongPasswordChecker($plain);

        return $this->passwordHasher->hash($plain);
    }

    public function validatePassword(string $plainPassword,string $actualPassword)
    {
        $this->passwordHasher->validate($plainPassword,$actualPassword);
    }
}
