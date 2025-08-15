<?php
namespace object\exceptionsClasses;

use Exception;

class TypeFloatException extends Exception
{
    public function __construct()
    {
        parent::__construct("Тип данных float");
    }
}
