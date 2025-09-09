<?php

namespace YoApy\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

class YoApy extends Facade
{
    protected static function getFacadeAccessor()
    {
        return \YoApy\Laravel\YoApyClient::class;
    }
}
