<?php

declare(strict_types=1);

namespace Tests\Module;

use Installer\Internal\Application\ApplicationInterface;
use Installer\Module\Rapira\Package;
use Spiral\RapiraBridge\Bootloader\HttpBootloader;

final class Rapira extends AbstractModule
{
    public function __construct()
    {
        parent::__construct(new Package());
    }

    public function getBootloaders(ApplicationInterface $application): array
    {
        return [
            HttpBootloader::class,
        ];
    }
}
