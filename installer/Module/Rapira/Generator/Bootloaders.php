<?php

declare(strict_types=1);

namespace Installer\Module\Rapira\Generator;

use Installer\Internal\Generator\Context;
use Installer\Internal\Generator\GeneratorInterface;
use Spiral\RapiraBridge\Bootloader\HttpBootloader;

final class Bootloaders implements GeneratorInterface
{
    public function process(Context $context): void
    {
        $context->kernel->addUse('Spiral\RapiraBridge\Bootloader', 'RapiraBridge');

        $context->kernel->load->addGroup(
            bootloaders: [
                HttpBootloader::class,
            ],
            comment: 'Rapira',
            priority: 3,
        );
    }
}
