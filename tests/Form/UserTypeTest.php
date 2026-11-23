<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Form;

use PHPUnit\Framework\MockObject\MockObject;
use Siganushka\UserBundle\Form\RegistrationType;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Siganushka\UserBundle\Form\Type\UserIdentifierType;
use Siganushka\UserBundle\Form\UserType;
use Siganushka\UserBundle\Identifier\EmailIdentifierType;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\PasswordHasher\EventListener\PasswordHasherListener;
use Symfony\Component\Form\Extension\PasswordHasher\Type\PasswordTypePasswordHasherExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validation;

final class UserTypeTest extends TypeTestCase
{
    /**
     * @var UserRepository&MockObject
     */
    private UserRepository $repository;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(UserRepository::class);
        $this->repository->method('getClassName')->willReturn(TestUser::class);

        parent::setUp();
    }

    public function testGetParent(): void
    {
        static::assertSame(RegistrationType::class, (new UserType())->getParent());
    }

    public function testBuildForm(): void
    {
        $form = $this->factory->create(UserType::class);

        static::assertTrue($form->has('identifier'));
        static::assertTrue($form->has('password'));
        static::assertTrue($form->has('enabled'));

        $enabled = $form->get('enabled');
        static::assertInstanceOf(CheckboxType::class, $enabled->getConfig()->getType()->getInnerType());
        static::assertSame('generic.enable', $enabled->getConfig()->getOption('label'));
        static::assertFalse($enabled->getConfig()->getOption('required'));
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
            new UserType(),
            new RegistrationType($this->repository),
            new UserIdentifierType(new EmailIdentifierType()),
            new EmailIdentifierType(),
            new RepeatedPasswordType(),
        ];
    }
}
