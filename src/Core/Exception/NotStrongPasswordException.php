<?php

namespace App\Core\Exception;

class NotStrongPasswordException extends \Exception
{
    protected $code = 409;
}
