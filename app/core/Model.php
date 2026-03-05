<?php

namespace Core;

abstract class Model
{
    protected static function db(): \mysqli
    {
        return Database::connection();
    }
}
