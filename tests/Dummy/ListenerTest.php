<?php

declare(strict_types=1);

namespace WyriHaximus\Tests\Broadcast\Dummy;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use RuntimeException;
use Throwable;
use WyriHaximus\Broadcast\Dummy\Event;
use WyriHaximus\Broadcast\Dummy\Listener;
use WyriHaximus\TestUtilities\TestCase;

#[CoversClass(Listener::class)]
final class ListenerTest extends TestCase
{
    #[Test]
    public function thisShouldNotBeDetected(): void
    {
        $called = false;
        /** @phpstan-ignore ergebnis.noAssignByReference */
        new Listener(static function () use (&$called): void {
            $called = true;
        })->thisShouldNotBeDetected('event');

        self::assertTrue($called);
    }

    #[Test]
    public function doNotHandle(): void
    {
        self::expectException(Throwable::class);
        self::expectException(RuntimeException::class);
        self::expectExceptionMessageIsOrContains('Should not be called');

        new Listener(static fn (): bool => false)->doNotHandle(new Event());
    }
}
