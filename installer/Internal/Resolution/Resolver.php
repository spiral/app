<?php

declare(strict_types=1);

namespace Installer\Internal\Resolution;

use Installer\Application\ComposerPackages;
use Installer\Internal\Application\ApplicationInterface;
use Installer\Internal\Package;
use Installer\Internal\Question\Option\BooleanOption;
use Installer\Internal\Question\Option\Option;

/**
 * Turns the choice of the user into a {@see Selection} by the rules the packages and options declare:
 * dependencies, conflicts and the RoadRunner plugins they need.
 *
 * The installer checks the rules while asking; the configurator resolves the stored choice again with
 * the same rules before any generator runs.
 */
final class Resolver
{
    public function __construct(
        private readonly ApplicationInterface $application,
    ) {}

    /**
     * @throws ConflictException When the package conflicts with an installed one, in either direction
     */
    public static function assertCompatible(Package $package, Package ...$installed): void
    {
        foreach ($installed as $other) {
            if (
                \in_array($other->getName(), $package->getConflicts(), true)
                || \in_array($package->getName(), $other->getConflicts(), true)
            ) {
                throw ConflictException::between($package->getName(), $other->getName());
            }
        }
    }

    /**
     * @param list<non-empty-string> $packages Names of the installed packages, dependencies included
     * @param array<class-string, mixed> $options Question class => value of the chosen boolean option
     *
     * @throws ConflictException
     */
    public function resolve(array $packages, array $options): Selection
    {
        $installed = [];
        foreach ($this->packageSources() as $package) {
            if (\in_array($package->getName(), $packages, true)) {
                self::assertCompatible($package, ...\array_values($installed));
                $installed[$package->getName()] ??= $package;
            }
        }

        $roadRunner = (new Package(ComposerPackages::RoadRunnerBridge))->getName();
        $plugins = [];
        if (isset($installed[$roadRunner])) {
            foreach ($this->pluginSources($installed, $options) as $plugin) {
                $plugins[$plugin] = true;
            }
        }

        return new Selection($packages, $options, \array_keys($plugins));
    }

    /**
     * Every package the application can install, dependencies included: required packages first, then
     * the packages of the question options in the order of the questions.
     *
     * @return \Generator<Package>
     */
    private function packageSources(): \Generator
    {
        foreach ($this->application->getPackages() as $package) {
            yield from $this->withDependencies($package);
        }

        foreach ($this->application->getQuestions() as $question) {
            foreach ($question->getOptions() as $option) {
                foreach ($option instanceof Option ? $option->getPackages() : [] as $package) {
                    yield from $this->withDependencies($package);
                }
            }
        }
    }

    /**
     * Plugins of the installed packages in the order of {@see packageSources()}, then plugins of the chosen
     * boolean options in the order of the questions.
     *
     * @param array<non-empty-string, Package> $installed
     * @param array<class-string, mixed> $options
     *
     * @return \Generator<non-empty-string>
     */
    private function pluginSources(array $installed, array $options): \Generator
    {
        foreach ($installed as $package) {
            yield from $package->getRoadRunnerPlugins();
        }

        foreach ($this->application->getQuestions() as $question) {
            foreach ($question->getOptions() as $option) {
                if (
                    $option instanceof BooleanOption
                    && \array_key_exists($question::class, $options)
                    && $options[$question::class] === $option->value
                ) {
                    yield from $option->roadRunnerPlugins;
                }
            }
        }
    }

    /**
     * @return \Generator<Package>
     */
    private function withDependencies(Package $package): \Generator
    {
        yield $package;

        foreach ($package->getDependencies() as $dependency) {
            yield from $this->withDependencies($dependency);
        }
    }
}
