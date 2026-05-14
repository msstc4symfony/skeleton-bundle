<?php

declare(strict_types=1);

namespace MSSTC4PHP\SkeletonBundle\Test\Unit\Service;

use MSSTC4PHP\SkeletonBundle\Service\Greeter;
use PHPUnit\Framework\TestCase;

final class GreeterTest extends TestCase
{
    public function testGreetsTheGivenName(): void
    {
        self::assertSame('Hello, world!', new Greeter()->greet('world'));
    }
}
