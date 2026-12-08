<?php

declare(strict_types=1);

namespace Tests\Unit\Internal\Resolution;

use Installer\Internal\Resolution\ConflictException;
use Installer\Internal\Resolution\Resolver;
use Installer\Module\ApplicationServer\Question as ServerQuestion;
use Installer\Module\Http\Package as HttpPackage;
use Installer\Module\Queue\Question as QueueQuestion;
use Installer\Module\Rapira\Package as RapiraPackage;
use Installer\Module\RoadRunnerBridge\Common\Package as RoadRunnerPackage;
use Tests\Fixtures\Application;
use Tests\TestCase;

final class ResolverTest extends TestCase
{
    public function testPluginsDoNotDependOnQuestionOrder(): void
    {
        // The server question goes before the queue one, whose plugin the RoadRunner generators read.
        $selection = $this->resolver()->resolve(
            ['spiral/http', 'spiral/roadrunner-bridge', 'roadrunner/cli'],
            [QueueQuestion::class => true],
        );

        $this->assertSame(['http', 'jobs'], $selection->roadRunnerPlugins);
    }

    public function testNoPluginsWithoutRoadRunner(): void
    {
        $selection = $this->resolver()->resolve(
            ['spiral/http', 'spiral/rapira-bridge'],
            [QueueQuestion::class => true],
        );

        $this->assertSame([], $selection->roadRunnerPlugins);
        $this->assertTrue($selection->hasPackage('spiral/rapira-bridge'));
        $this->assertTrue($selection->getOption(QueueQuestion::class));
    }

    public function testDeclinedOptionAddsNoPlugins(): void
    {
        $selection = $this->resolver()->resolve(['spiral/http', 'spiral/roadrunner-bridge'], []);

        $this->assertSame(['http'], $selection->roadRunnerPlugins);
    }

    public function testConflictingPackagesAreRejected(): void
    {
        $this->expectException(ConflictException::class);
        $this->expectExceptionMessage(
            '"spiral/rapira-bridge" cannot be installed together with "spiral/roadrunner-bridge"',
        );

        $this->resolver()->resolve(['spiral/http', 'spiral/roadrunner-bridge', 'spiral/rapira-bridge'], []);
    }

    public function testConflictIsCheckedInBothDirections(): void
    {
        $this->expectException(ConflictException::class);

        // Only the Rapira package declares the conflict.
        Resolver::assertCompatible(new RoadRunnerPackage(), new HttpPackage(), new RapiraPackage());
    }

    public function testCompatiblePackagesPass(): void
    {
        Resolver::assertCompatible(new RapiraPackage(), new HttpPackage());

        $this->addToAssertionCount(1);
    }

    private function resolver(): Resolver
    {
        return new Resolver(new Application(
            name: 'Test',
            packages: [new HttpPackage()],
            questions: [new ServerQuestion(), new QueueQuestion()],
        ));
    }
}
