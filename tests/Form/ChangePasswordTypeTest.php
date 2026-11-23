<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Form;

use Siganushka\UserBundle\Form\ChangePasswordType;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\PasswordHasher\EventListener\PasswordHasherListener;
use Symfony\Component\Form\Extension\PasswordHasher\Type\PasswordTypePasswordHasherExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\Validator\Constraints\UserPassword;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Validation;

final class ChangePasswordTypeTest extends TypeTestCase
{
    public function testBuildForm(): void
    {
        $form = $this->factory->create(ChangePasswordType::class);

        static::assertTrue($form->has('currentPassword'));
        static::assertTrue($form->has('newPassword'));

        $currentPassword = $form->get('currentPassword');
        static::assertInstanceOf(PasswordType::class, $currentPassword->getConfig()->getType()->getInnerType());
        static::assertFalse($currentPassword->getConfig()->getOption('mapped'));
        static::assertSame('SiganushkaUserBundle', $currentPassword->getConfig()->getOption('translation_domain'));

        $currentConstraints = $currentPassword->getConfig()->getOption('constraints');
        static::assertIsArray($currentConstraints);
        static::assertInstanceOf(UserPassword::class, $currentConstraints[0]);

        $newPassword = $form->get('newPassword');
        static::assertInstanceOf(RepeatedPasswordType::class, $newPassword->getConfig()->getType()->getInnerType());
        static::assertSame('New Password', $newPassword->getConfig()->getOption('label'));

        $newConstraints = $newPassword->getConfig()->getOption('constraints');
        static::assertIsArray($newConstraints);
        static::assertInstanceOf(NotBlank::class, $newConstraints[0]);
    }

    protected function getExtensions(): array
    {
        return [
            new ValidatorExtension(Validation::createValidator()),
        ];
    }

    protected function getTypeExtensions(): array
    {
        return [
            new PasswordTypePasswordHasherExtension(new PasswordHasherListener($this->createMock(UserPasswordHasherInterface::class))),
        ];
    }

    protected function getTypes(): array
    {
        return [
            new ChangePasswordType(),
            new RepeatedPasswordType(),
        ];
    }
}
