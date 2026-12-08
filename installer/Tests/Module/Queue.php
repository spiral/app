<?php

declare(strict_types=1);

namespace Tests\Module;

use Installer\Internal\Application\ApplicationInterface;
use Installer\Module\Queue\Generator\Config;
use Installer\Module\Queue\Generator\Skeleton;
use Spiral\Queue\Bootloader\QueueBootloader;

final class Queue extends AbstractModule
{
    public function getGenerators(ApplicationInterface $application): array
    {
        return [
            Config::class,
            Skeleton::class,
        ];
    }

    public function getBootloaders(ApplicationInterface $application): array
    {
        return [
            QueueBootloader::class,
        ];
    }

    public function getCopiedResources(ApplicationInterface $application): array
    {
        if ($application->isRoadRunnerPluginRequired('jobs')) {
            return [];
        }

        return [
            'config' => 'app/config',
        ];
    }

    public function getEnvironmentVariables(ApplicationInterface $application): array
    {
        if ($application->isRoadRunnerPluginRequired('jobs')) {
            return [];
        }

        return [
            'QUEUE_CONNECTION' => 'sync',
        ];
    }
}
