<?php

namespace Blemli\Filaprint\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Blemli\Filaprint\Filaprint
 */
class Filaprint extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Blemli\Filaprint\Filaprint::class;
    }
}
