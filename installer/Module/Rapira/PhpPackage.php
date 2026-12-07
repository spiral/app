<?php

declare(strict_types=1);

namespace Installer\Module\Rapira;

use Installer\Application\ComposerPackages;
use Installer\Internal\Package;

/**
 * Raises the PHP requirement of the application to the one of spiral/rapira-bridge.
 */
final class PhpPackage extends Package
{
    public function __construct()
    {
        parent::__construct(ComposerPackages::Php84);
    }
}
