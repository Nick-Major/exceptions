<?php
namespace object\exceptionsClasses;

use Exception;

class TypeNullException extends Exception
{
    public function __construct()
    {
        parent::__construct("Тип данных null");
    }
}
