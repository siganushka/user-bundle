<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\SiganushkaUserBundle;

final class SiganushkaUserBundleTest extends TestCase
{
    public function testGetPath(): void
    {
        static::assertSame(\dirname(__DIR__), (new SiganushkaUserBundle())->getPath());
    }
}
