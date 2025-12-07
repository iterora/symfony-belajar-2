<?php

namespace App\Infrastructure\DTO;

use App\Core\Entity\User;
use App\Core\Exception\ValidationException;
use Framework\Validation\Validation;
use JMS\Serializer\Serializer;

class UserDTO
{
    private string $username;
    private string $email;
    private string $password;
    private array $role;

    public function mapToDto(array $payload,Serializer $serializer)
    {
        /**@var $user UserDTO*/
        $user = $serializer->fromArray($payload,UserDTO::class);


        $this->username = $user->getUsername();
        $this->password = $user->getPassword();
        $this->email    = $user->getEmail();
        $this->role     = $user->getRole();
    }

    /**
     * @throws ValidationException
     */
    public function runValidation(array $payload, Validation $validation)
    {
        $validation->setRule('email',['required','email']);
        $validation->setRule('password',['required','minLength:8']);

        $result = $validation->validate($payload);

        if ($result == false){
            throw new ValidationException();
        }
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getRole(): array
    {
        return $this->role;
    }

    public function setRole(array $role): void
    {
        $this->role = $role;
    }


}
