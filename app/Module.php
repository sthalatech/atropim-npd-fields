<?php

declare(strict_types=1);

namespace NpdFields;

use Atro\Core\ModuleManager\AbstractModule;

class Module extends AbstractModule
{
    public static function getLoadOrder(): int
    {
        return 9100;
    }
}
