<?php

namespace App\Infrastructure\Controller;

use App\Core\Entity\User;
use App\Core\Exception\EmailAlreadyUsedException;
use App\Core\Exception\NotStrongPasswordException;
use App\Core\Exception\ValidationException;
use App\Core\Service\UserService;
use App\Infrastructure\DTO\ApiResponse;
use App\Infrastructure\DTO\UserDTO;
use App\Infrastructure\Helper\PasswordHasherFactory;
use Framework\Validation\Validation;
use JMS\Serializer\Serializer;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class UserController extends AbstractController
{
    private UserService $userService;
    private ApiResponse $apiResponse;


    public function __construct(UserService $userService,
                                ApiResponse $apiResponse)
    {
        $this->userService = $userService;
        $this->apiResponse = $apiResponse;
    }

    /**
     * Register new user account
     *
     * Request body (JSON):
     * {
     *   "email": "user@example.com",
     *   "password": "SecurePass123!",
     *   "role": "user"
     * }
     * Note :
     * - password : min 8 chars, mixed case, number, special char
     *
     * Responses:
     * - 201: User created successfully
     * - 422: Validation error or weak password
     * - 409: Email already registered
     *
     * @throws ValidationException
     * @throws NotStrongPasswordException
     * @throws EmailAlreadyUsedException
     */
    #[Route("/api/register",methods: ["POST"])]
    public function register(PasswordHasherInterface $passwordHasher,
                             Request $request,Serializer $serializer)
    {
        $validation  = new Validation();
        $user        = new UserDTO();

        $payload     = $request->toArray();

        try {
            $user->runValidation($payload, $validation);

            // mapping dari payload ke entity
            $user = $serializer->fromArray($payload,User::class);

            $passwordHasher = PasswordHasherFactory::passwordHasherService($passwordHasher);

            $this->userService->register($user,$passwordHasher);

            return $this->apiResponse->responseCreated();

        } catch (ValidationException $e) {

            return $this->apiResponse->responseUnprocessableEntity($validation->getErrors());

        }catch (NotStrongPasswordException $exception){

            return $this->apiResponse->responseUnprocessableEntity(
                null, $exception->getMessage(),$exception->getCode());

        }catch (EmailAlreadyUsedException $exception){
            return $this->apiResponse->responseConflict($exception->getMessage());
        }

    }
}
