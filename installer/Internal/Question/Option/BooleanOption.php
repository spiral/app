<?php

declare(strict_types=1);

namespace Installer\Internal\Question\Option;

use Installer\Internal\Generator\GeneratorInterface;

final class BooleanOption extends AbstractOption
{
    /**
     * @param GeneratorInterface[] $generators
     * @param list<non-empty-string> $roadRunnerPlugins RoadRunner plugins the option needs when the
     *        application runs on RoadRunner
     */
    public function __construct(
        string $name,
        public readonly bool $value = true,
        public readonly array $generators = [],
        public readonly array $roadRunnerPlugins = [],
    ) {
        parent::__construct($name);
    }
}
