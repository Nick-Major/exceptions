<?php
namespace object\exceptionsClasses;

use Exception;

class TypeStringException extends Exception
{
    public function __construct()
    {
        parent::__construct("Тип данных string");
    }
}
