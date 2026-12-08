<?php

declare(strict_types=1);

namespace Installer\Module\RoadRunnerBridge\Common\Generator;

use Installer\Internal\Generator\Context;
use Installer\Internal\Generator\GeneratorInterface;

final class CacheConfig implements GeneratorInterface
{
    public function process(Context $context): void
    {
        if (!$context->application->isRoadRunnerPluginRequired('kv')) {
            return;
        }

        $context->envConfigurator->addGroup(
            values: [
                'CACHE_STORAGE' => 'rr-local',
            ],
            comment: 'Cache',
            priority: 7,
        );

        $context->resource
            ->copy('config/cache.php', 'app/config/cache.php');
    }
}
