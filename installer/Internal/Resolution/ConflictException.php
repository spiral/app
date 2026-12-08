<?php

declare(strict_types=1);

namespace Installer\Internal\Resolution;

final class ConflictException extends \RuntimeException
{
    public static function between(string $package, string $installed): self
    {
        return new self(\sprintf('Package "%s" cannot be installed together with "%s".', $package, $installed));
    }
}
