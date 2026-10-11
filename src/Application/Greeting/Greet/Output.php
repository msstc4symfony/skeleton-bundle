<?php

declare(strict_types=1);

namespace Msstc4Symfony\SkeletonBundle\Application\Greeting\Greet;

final readonly class Output
{
    public function __construct(public string $message)
    {
    }
}
