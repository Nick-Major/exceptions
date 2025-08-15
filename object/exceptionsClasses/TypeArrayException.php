<?php
namespace object\exceptionsClasses;

use Exception;

class TypeArrayException extends Exception
{
    public function __construct()
    {
        parent::__construct("Тип данных array");
    }
}
