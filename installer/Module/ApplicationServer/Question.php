<?php

declare(strict_types=1);

namespace Installer\Module\ApplicationServer;

use Installer\Internal\Question\AbstractQuestion;
use Installer\Internal\Question\Option\Option;
use Installer\Module\Rapira\Package as RapiraPackage;
use Installer\Module\RoadRunnerBridge\Common\Package as RoadRunnerBridgePackage;
use Installer\Module\SapiBridge\Package as SapiBridgePackage;

final class Question extends AbstractQuestion
{
    /**
     * @param Option[] $options
     */
    public function __construct(
        string $question = 'Which application server do you want to use?',
        bool $required = true,
        array $options = [
            new Option(name: 'RoadRunner', packages: [
                new RoadRunnerBridgePackage(),
                new SapiBridgePackage(),
            ]),
            new Option(name: 'Rapira', packages: [
                new RapiraPackage(),
            ]),
        ],
        int $default = 1,
    ) {
        parent::__construct($question, $required, $options, default: $default);
    }

    public function getHelp(): ?string
    {
        return <<<'HELP'
        Both servers keep the application in memory between requests, and the application also runs behind
        a classic web server (Nginx, Apache, IIS) with PHP-FPM.
        RoadRunner (https://roadrunner.dev) is a PHP application server written in Go, with queues, cache,
        gRPC, Temporal and metrics plugins. The SAPI bridge is installed with it for classic web servers.
        Rapira (https://rapira.rs) is a PHP application server written in Rust that embeds PHP. It needs PHP 8.4+.
        HELP;
    }
}
