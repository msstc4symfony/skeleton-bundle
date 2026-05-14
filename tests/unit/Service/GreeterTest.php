<?php

declare(strict_types=1);

namespace MSSTC4PHP\SkeletonBundle\Test\Unit\Service;

use PHPUnit\Framework\TestCase;
use MSSTC4PHP\SkeletonBundle\Service\Greeter;

final class GreeterTest extends TestCase
{
    public function testGreetsTheGivenName(): void
    {
        self::assertSame('Hello, world!', new Greeter()->greet('world'));
    }
}
