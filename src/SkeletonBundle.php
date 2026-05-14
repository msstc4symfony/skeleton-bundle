<?php

declare(strict_types=1);

namespace MSSTC4PHP\SkeletonBundle;

use Override;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;
use MSSTC4PHP\SkeletonBundle\DependencyInjection\SkeletonExtension;

final class SkeletonBundle extends Bundle
{
    #[Override]
    public function getContainerExtension(): ExtensionInterface
    {
        return new SkeletonExtension();
    }
}
