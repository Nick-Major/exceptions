<?php
namespace object\exceptionsClasses;

use Exception;

class TypeBoolException extends Exception
{
    public function __construct()
    {
        parent::__construct("Тип данных bool");
    }
}
