<?php

declare(strict_types=1);

namespace MSSTC4PHP\SkeletonBundle\Test\Integration\Kernel;

use Override;
use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use MSSTC4PHP\SkeletonBundle\SkeletonBundle;

final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        return [
            new FrameworkBundle(),
            new SkeletonBundle(),
        ];
    }

    #[Override]
    public function getCacheDir(): string
    {
        return sys_get_temp_dir() . '/msstc4php-skeleton-test/cache/' . $this->environment;
    }

    #[Override]
    public function getLogDir(): string
    {
        return sys_get_temp_dir() . '/msstc4php-skeleton-test/log';
    }

    protected function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'http_method_override' => false,
            // 7.0+ default; setting explicitly silences the Symfony 6.4 deprecation
            // that phpunit-bridge promotes to a fatal under max[direct]=0.
            'handle_all_throwables' => true,
            'test' => true,
            'router' => ['utf8' => true],
            // 'php_errors.log' defaults to true in 7+ and registers a global error handler
            // that survives kernel shutdown — trips PHPUnit's failOnRisky. Force off.
            'php_errors' => ['log' => false],
        ]);

        // Silence Symfony's default console logger — it writes to stdout/stderr and
        // trips beStrictAboutOutputDuringTests during functional tests.
        $container->services()
            ->set('logger', NullLogger::class)
            ->public()
        ;
    }

    // Uncomment when the bundle has #[Route]-bearing controllers:
    //
    // protected function configureRoutes(RoutingConfigurator $routes): void
    // {
    //     $routes->import(
    //         \dirname(__DIR__, 3) . '/src/Controller/',
    //         'attribute',
    //     );
    // }
}
