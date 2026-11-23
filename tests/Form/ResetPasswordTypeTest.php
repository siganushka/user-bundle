<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Form;

use Siganushka\UserBundle\Form\ResetPasswordType;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Symfony\Component\Form\Extension\PasswordHasher\EventListener\PasswordHasherListener;
use Symfony\Component\Form\Extension\PasswordHasher\Type\PasswordTypePasswordHasherExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Validation;

final class ResetPasswordTypeTest extends TypeTestCase
{
    public function testBuildForm(): void
    {
        $form = $this->factory->create(ResetPasswordType::class);

        static::assertTrue($form->has('newPassword'));

        $newPassword = $form->get('newPassword');
        static::assertInstanceOf(RepeatedPasswordType::class, $newPassword->getConfig()->getType()->getInnerType());
        static::assertSame('New Password', $newPassword->getConfig()->getOption('label'));

        $constraints = $newPassword->getConfig()->getOption('constraints');
        static::assertIsArray($constraints);
        static::assertInstanceOf(NotBlank::class, $constraints[0]);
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
            new ResetPasswordType(),
            new RepeatedPasswordType(),
        ];
    }
}
