<?php

namespace App\Core\Service\PasswordHasher;

use Symfony\Component\PasswordHasher\Exception\InvalidPasswordException;

interface PasswordHasher
{
    public function hash(string $plainPassword):string;
    /**
     * @throws InvalidPasswordException
    */
    public function validate(string $plainPassword,string $actualPassword):bool;
}
