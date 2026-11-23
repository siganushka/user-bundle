<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Entity;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Siganushka\UserBundle\Tests\Fixtures\TestUserLogin;

final class AbstractUserLoginTest extends TestCase
{
    public function testDefaults(): void
    {
        $login = new TestUserLogin();

        static::assertNull($login->getId());
        static::assertNull($login->getUser());
        static::assertNull($login->getClientIp());
        static::assertNull($login->getUserAgent());
        static::assertNull($login->getAuthenticator());
        static::assertNull($login->getCreatedAt());
    }

    public function testSettersAreFluentAndKeepValues(): void
    {
        $login = new TestUserLogin();
        $user = new TestUser();
        $createdAt = new \DateTimeImmutable('2024-01-01 00:00:00');

        static::assertSame($login, $login->setUser($user));
        static::assertSame($login, $login->setClientIp('10.0.0.1'));
        static::assertSame($login, $login->setUserAgent('Mozilla/5.0'));
        static::assertSame($login, $login->setAuthenticator('authenticator'));
        static::assertSame($login, $login->setCreatedAt($createdAt));

        static::assertSame($user, $login->getUser());
        static::assertSame('10.0.0.1', $login->getClientIp());
        static::assertSame('Mozilla/5.0', $login->getUserAgent());
        static::assertSame('authenticator', $login->getAuthenticator());
        static::assertSame($createdAt, $login->getCreatedAt());

        static::assertSame($login, $login->setUser(null));
        static::assertNull($login->getUser());
    }
}
