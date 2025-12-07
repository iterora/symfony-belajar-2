<?php

namespace App\Core\Exception;

class ValidationException extends \Exception
{
    protected $code = 422;

}
