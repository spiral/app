<?php

declare(strict_types=1);

namespace Installer\Module\Rapira\Generator;

use Installer\Internal\Generator\Context;
use Installer\Internal\Generator\GeneratorInterface;

/**
 * Points the `serve` and `serve:dev` composer scripts, written for RoadRunner in the installer's
 * composer.json, at the Rapira binary.
 */
final class ServeScripts implements GeneratorInterface
{
    private const COMMAND = './rapira serve rapira.toml';

    public function process(Context $context): void
    {
        $composer = $context->composer;
        if ($composer === null) {
            return;
        }

        foreach (['serve', 'serve:dev'] as $name) {
            $commands = $composer->getScript($name);
            if (!\is_array($commands)) {
                continue;
            }

            // Rapira has no side services, so `serve:dev` loses the Trap that RoadRunner starts.
            $composer->setScript($name, \array_map(
                static fn(string $command): string => \str_starts_with($command, './rr ') ? self::COMMAND : $command,
                $commands,
            ));
        }

        $download = $composer->getScript('rr:download');
        if ($download !== null) {
            $composer->removeScript('rr:download');
            $composer->setScript('rapira:download', $download);
        }
    }
}
