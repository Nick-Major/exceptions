<?php
namespace object\exceptionsClasses;

use Exception;

class TypeIntException extends Exception
{
    public function __construct()
    {
        parent::__construct("Тип данных int");
    }
}
