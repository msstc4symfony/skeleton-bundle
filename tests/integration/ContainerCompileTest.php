<?php

declare(strict_types=1);

namespace MSSTC4PHP\SkeletonBundle\Test\Integration;

use Override;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Filesystem\Filesystem;
use MSSTC4PHP\SkeletonBundle\Service\Greeter;
use MSSTC4PHP\SkeletonBundle\SkeletonBundle;
use MSSTC4PHP\SkeletonBundle\Test\Integration\Kernel\TestKernel;

/**
 * Smoke test: boots a real Symfony kernel with FrameworkBundle + this bundle and
 * asserts that container compilation works and the example service resolves.
 * Add per-service / per-route assertions as the bundle grows.
 */
final class ContainerCompileTest extends KernelTestCase
{
    protected function setUp(): void
    {
        new Filesystem()->remove(sys_get_temp_dir() . '/msstc4php-skeleton-test');
    }

    #[Override]
    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    public function testKernelBootsAndRegistersBundle(): void
    {
        $kernel = self::bootKernel();

        self::assertArrayHasKey('SkeletonBundle', $kernel->getBundles());
        self::assertInstanceOf(SkeletonBundle::class, $kernel->getBundles()['SkeletonBundle']);
    }

    public function testGreeterIsResolvable(): void
    {
        self::bootKernel();
        $container = self::getContainer();

        self::assertTrue($container->has(Greeter::class));
        self::assertInstanceOf(Greeter::class, $container->get(Greeter::class));
    }
}
