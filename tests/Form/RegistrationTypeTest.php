<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Form;

use PHPUnit\Framework\MockObject\MockObject;
use Siganushka\UserBundle\Form\RegistrationType;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Siganushka\UserBundle\Form\Type\UserIdentifierType;
use Siganushka\UserBundle\Identifier\EmailIdentifierType;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Form\Extension\PasswordHasher\EventListener\PasswordHasherListener;
use Symfony\Component\Form\Extension\PasswordHasher\Type\PasswordTypePasswordHasherExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validation;

final class RegistrationTypeTest extends TypeTestCase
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

    public function testDefaultOptions(): void
    {
        $form = $this->factory->create(RegistrationType::class);

        static::assertSame(TestUser::class, $form->getConfig()->getOption('data_class'));

        $constraints = $form->getConfig()->getOption('constraints');
        static::assertIsArray($constraints);
        static::assertInstanceOf(UniqueEntity::class, $constraints[0]);

        static::assertTrue($form->has('identifier'));
        static::assertTrue($form->has('password'));
    }

    public function testPasswordIsRequiredForNewUser(): void
    {
        $form = $this->factory->create(RegistrationType::class);

        $password = $form->get('password');
        static::assertTrue($password->getConfig()->getOption('required'));
        static::assertInstanceOf(RepeatedPasswordType::class, $password->getConfig()->getType()->getInnerType());

        $validationGroups = $form->getConfig()->getOption('validation_groups');
        static::assertIsCallable($validationGroups);
        static::assertSame(['Default', 'PasswordRequired'], $validationGroups($form));
    }

    public function testPasswordIsOptionalForPersistedUser(): void
    {
        $user = $this->createMock(TestUser::class);
        $user->method('getId')->willReturn(1);

        $form = $this->factory->create(RegistrationType::class, $user);

        static::assertFalse($form->get('password')->getConfig()->getOption('required'));

        $validationGroups = $form->getConfig()->getOption('validation_groups');
        static::assertIsCallable($validationGroups);
        static::assertSame(['Default'], $validationGroups($form));
    }

    public function testFinishViewAddsHelpForPersistedUser(): void
    {
        $user = $this->createMock(TestUser::class);
        $user->method('getId')->willReturn(1);

        $view = $this->factory->create(RegistrationType::class, $user)->createView();

        static::assertSame(
            'Please do not fill in if you do not want to change the password.',
            $view['password']['first']->vars['help']
        );
        static::assertSame(['class' => 'text-warning'], $view['password']['first']->vars['help_attr']);
    }

    public function testFinishViewWithoutPersistedUser(): void
    {
        $view = $this->factory->create(RegistrationType::class)->createView();

        static::assertNull($view['password']['first']->vars['help']);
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
            new RegistrationType($this->repository),
            new UserIdentifierType(new EmailIdentifierType()),
            new EmailIdentifierType(),
            new RepeatedPasswordType(),
        ];
    }
}
