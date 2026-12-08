<?php

declare(strict_types=1);

namespace Installer\Internal\Resolution;

/**
 * The resolved choice of the user: what the generators build the application from.
 * Generators read it and never change it, so the order they run in does not change what they see.
 */
final class Selection
{
    /**
     * @param list<non-empty-string> $packages Names of the installed packages, dependencies included
     * @param array<class-string, mixed> $options Question class => value of the chosen boolean option
     * @param list<non-empty-string> $roadRunnerPlugins RoadRunner plugins the application needs; empty
     *        when the application does not run on RoadRunner
     */
    public function __construct(
        public readonly array $packages = [],
        public readonly array $options = [],
        public readonly array $roadRunnerPlugins = [],
    ) {}

    public function hasPackage(string $name): bool
    {
        return \in_array($name, $this->packages, true);
    }

    /**
     * @param class-string $question
     */
    public function getOption(string $question): mixed
    {
        return $this->options[$question] ?? null;
    }

    public function isRoadRunnerPluginRequired(string $plugin): bool
    {
        return \in_array($plugin, $this->roadRunnerPlugins, true);
    }
}
