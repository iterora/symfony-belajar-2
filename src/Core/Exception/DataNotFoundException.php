<?php

namespace App\Core\Exception;

class DataNotFoundException extends \Exception
{
    protected $code = 404;
}
