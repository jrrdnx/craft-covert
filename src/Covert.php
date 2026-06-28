<?php

declare(strict_types=1);

namespace jrrdnx\covert;

use CraftCms\Cms\Plugin\Plugin;
use jrrdnx\covert\fields\Covert as CovertField;

class Covert extends Plugin
{
    public string $handle = 'covert';

    protected array $fieldTypes = [
        CovertField::class,
    ];
}
