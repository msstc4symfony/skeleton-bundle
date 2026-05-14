<?php

declare(strict_types=1);

namespace MSSTC4PHP\SkeletonBundle\Service;

/**
 * Trivial example service to verify the autowiring + test pipeline end-to-end.
 * Delete (or replace) when you start writing the real bundle.
 */
final readonly class Greeter
{
    public function greet(string $name): string
    {
        return sprintf('Hello, %s!', $name);
    }
}
