<?php

declare(strict_types=1);

namespace Installer\Internal\Configurator;

/**
 * Builds the `dload.xml` that lists the binaries of the application: the application server
 * (RoadRunner or Rapira) and, for gRPC, the tools `grpc:generate` runs.
 */
final class DloadConfigGenerator
{
    private const ROADRUNNER = [
        'rr' => '^3.0',
    ];
    private const RAPIRA = [
        'rapira' => '^0.10',
    ];

    /**
     * The protoc major must match the installed `google/protobuf` (5.36 → protoc 36.x).
     */
    private const GRPC_SOFTWARE = [
        'buf' => '^1.50',
        'protoc' => '^36.0',
        'protoc-gen-php-grpc' => '^3.0',
    ];

    /**
     * @param string[] $plugins RoadRunner plugins used by the application
     * @param bool $roadRunner Whether the application runs on RoadRunner
     * @param bool $rapira Whether the application runs on Rapira
     *
     * @return array<non-empty-string, non-empty-string> Software alias => version constraint
     */
    public function software(array $plugins, bool $roadRunner, bool $rapira): array
    {
        $software = [];

        if ($roadRunner) {
            $software += \in_array('grpc', $plugins, true)
                ? self::ROADRUNNER + self::GRPC_SOFTWARE
                : self::ROADRUNNER;
        }

        if ($rapira) {
            $software += self::RAPIRA;
        }

        return $software;
    }

    /**
     * @param array<non-empty-string, non-empty-string> $software
     */
    public function render(array $software): string
    {
        $actions = '';
        foreach ($software as $name => $version) {
            $actions .= \sprintf("        <download software=\"%s\" version=\"%s\"/>\n", $name, $version);
        }

        return <<<XML
            <?xml version="1.0"?>
            <dload xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
                   xsi:noNamespaceSchemaLocation="vendor/internal/dload/dload.xsd"
                   temp-dir="./runtime">
                <actions>
            {$actions}    </actions>
            </dload>

            XML;
    }
}
