<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\DependencyInjection;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Controller\UserController;
use Siganushka\UserBundle\DependencyInjection\SiganushkaUserExtension;
use Siganushka\UserBundle\Entity\AbstractUser;
use Siganushka\UserBundle\Entity\AbstractUserLogin;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Siganushka\UserBundle\Identifier\EmailIdentifierType;
use Siganushka\UserBundle\Identifier\IdentifierType;
use Siganushka\UserBundle\Identifier\IdentifierTypeInterface;
use Siganushka\UserBundle\Repository\UserLoginRepository;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Siganushka\UserBundle\Tests\Fixtures\TestUserLogin;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Validator\Constraints\PasswordStrength;

final class SiganushkaUserExtensionTest extends TestCase
{
    public function testLoadDefaultConfig(): void
    {
        $container = $this->createContainerWithConfig([
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
        ]);

        static::assertTrue($container->hasDefinition(UserRepository::class));
        static::assertTrue($container->hasDefinition(UserLoginRepository::class));
        static::assertTrue($container->hasDefinition(RepeatedPasswordType::class));

        static::assertSame(TestUser::class, $container->getDefinition(UserRepository::class)->getArgument('$entityClass'));
        static::assertSame(TestUserLogin::class, $container->getDefinition(UserLoginRepository::class)->getArgument('$entityClass'));
        static::assertSame(PasswordStrength::STRENGTH_WEAK, $container->getDefinition(RepeatedPasswordType::class)->getArgument('$passwordStrengthMinScore'));

        static::assertTrue($container->hasAlias(IdentifierTypeInterface::class));
        static::assertSame(IdentifierType::class, (string) $container->getAlias(IdentifierTypeInterface::class));

        $controller = $container->getDefinition(UserController::class);
        static::assertTrue($controller->isAutowired());
        static::assertFalse($controller->isAutoconfigured());
        static::assertTrue($controller->hasTag('controller.service_arguments'));
        static::assertTrue($controller->hasTag('container.service_subscriber'));
    }

    public function testLoadCustomConfig(): void
    {
        $container = $this->createContainerWithConfig([
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
            'identifier_type' => EmailIdentifierType::class,
            'password_strength_min_score' => -1,
        ]);

        static::assertSame(-1, $container->getDefinition(RepeatedPasswordType::class)->getArgument('$passwordStrengthMinScore'));
        static::assertSame(EmailIdentifierType::class, (string) $container->getAlias(IdentifierTypeInterface::class));
    }

    public function testPrepend(): void
    {
        $container = new ContainerBuilder();

        $extension = new SiganushkaUserExtension();
        $extension->prepend($container);

        static::assertSame([], $container->getExtensionConfig('doctrine'));

        $container->prependExtensionConfig('siganushka_user', [
            'user_class' => TestUser::class,
            'user_login_class' => TestUserLogin::class,
        ]);

        $extension->prepend($container);

        static::assertSame([[
            'orm' => [
                'resolve_target_entities' => [
                    AbstractUser::class => TestUser::class,
                    AbstractUserLogin::class => TestUserLogin::class,
                ],
            ],
        ]], $container->getExtensionConfig('doctrine'));
    }

    /**
     * @param array<string, mixed> $config
     */
    private function createContainerWithConfig(array $config): ContainerBuilder
    {
        $container = new ContainerBuilder();
        (new SiganushkaUserExtension())->load([$config], $container);

        return $container;
    }
}
