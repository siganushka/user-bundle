<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\DependencyInjection\Configuration;
use Siganushka\UserBundle\Entity\AbstractUser;
use Siganushka\UserBundle\Entity\AbstractUserLogin;
use Siganushka\UserBundle\Identifier\EmailIdentifierType;
use Siganushka\UserBundle\Identifier\IdentifierType;
use Siganushka\UserBundle\Identifier\IdentifierTypeInterface;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Siganushka\UserBundle\Tests\Fixtures\TestUserLogin;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\Config\Definition\Processor;
use Symfony\Component\Validator\Constraints\PasswordStrength;

final class ConfigurationTest extends TestCase
{
    private Processor $processor;

    protected function setUp(): void
    {
        $this->processor = new Processor();
    }

    public function testDefaultConfig(): void
    {
        $config = $this->processor->processConfiguration(new Configuration(), [[
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
        ]]);

        static::assertSame(TestUser::class, $config['user_class']);
        static::assertSame(TestUserLogin::class, $config['user_login_class']);
        static::assertSame(IdentifierType::class, $config['identifier_type']);
        static::assertSame(PasswordStrength::STRENGTH_WEAK, $config['password_strength_min_score']);
    }

    public function testCustomConfig(): void
    {
        $config = $this->processor->processConfiguration(new Configuration(), [[
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
            'identifier_type' => EmailIdentifierType::class,
            'password_strength_min_score' => -1,
        ]]);

        static::assertSame(EmailIdentifierType::class, $config['identifier_type']);
        static::assertSame(-1, $config['password_strength_min_score']);
    }

    public function testUserClassRequired(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage('The child config "user_class" under "siganushka_user" must be configured.');

        $this->processor->processConfiguration(new Configuration(), [[]]);
    }

    public function testUserClassInvalid(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage(\sprintf('The value must be instanceof %s, "stdClass" given.', AbstractUser::class));

        $this->processor->processConfiguration(new Configuration(), [[
            'user_class' => \stdClass::class,
        ]]);
    }

    public function testUserLoginClassInvalid(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage(\sprintf('The value must be instanceof %s, "stdClass" given.', AbstractUserLogin::class));

        $this->processor->processConfiguration(new Configuration(), [[
            'user_class' => TestUser::class,
            'user_login_class' => \stdClass::class,
        ]]);
    }

    public function testIdentifierTypeInvalid(): void
    {
        $this->expectException(InvalidConfigurationException::class);
        $this->expectExceptionMessage(\sprintf('The value must be instanceof %s, "stdClass" given.', IdentifierTypeInterface::class));

        $this->processor->processConfiguration(new Configuration(), [[
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
            'identifier_type' => \stdClass::class,
        ]]);
    }

    public function testPasswordStrengthMinScoreInvalid(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        $this->processor->processConfiguration(new Configuration(), [[
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
            'password_strength_min_score' => 99,
        ]]);
    }
}
