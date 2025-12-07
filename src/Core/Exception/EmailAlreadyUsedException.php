<?php

namespace App\Core\Exception;

class EmailAlreadyUsedException extends \Exception
{
    protected $code = 409;

    public function __construct(?string $message=null)
    {
        if ($message == null){
            $message = "email already registered";
        }
        parent::__construct($message);
    }
}
