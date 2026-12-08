<?php

declare(strict_types=1);

namespace Installer\Module\Rapira;

use Installer\Application\ComposerPackages;
use Installer\Internal\Package as BasePackage;
use Installer\Internal\Readme\Block\FileBlock;
use Installer\Internal\Readme\Block\ListBlock;
use Installer\Internal\Readme\Section;
use Installer\Module\Rapira\Generator\Bootloaders;
use Installer\Module\Rapira\Generator\ServeScripts;
use Installer\Module\RoadRunnerBridge\Common\DloadPackage;

final class Package extends BasePackage
{
    public function __construct()
    {
        parent::__construct(
            package: ComposerPackages::RapiraBridge,
            resources: [
                'rapira.toml' => 'rapira.toml',
            ],
            generators: [
                new Bootloaders(),
                new ServeScripts(),
            ],
            dependencies: [
                new DloadPackage(),
            ],
            conflicts: [
                ComposerPackages::RoadRunnerBridge,
            ],
        );
    }

    public function getReadme(): array
    {
        return [
            Section::Configuration->value => [
                new ListBlock([
                    'The settings for Rapira are in a file `rapira.toml` at the main folder of the app.',
                    'Documentation: https://rapira.rs/docs/configuration/',
                ], $this->getTitle()),
            ],
            Section::Usage->value => [
                new FileBlock(__DIR__ . '/readme/usage.md'),
            ],
            Section::ConsoleCommands->value => [
                new FileBlock(__DIR__ . '/readme/download.md'),
            ],
        ];
    }
}
