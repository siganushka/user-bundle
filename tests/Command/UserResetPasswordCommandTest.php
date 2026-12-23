<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Command;

use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Command\UserResetPasswordCommand;
use Siganushka\UserBundle\Form\Type\RepeatedPasswordType;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Form\AbstractTypeExtension;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\Form\Extension\PasswordHasher\EventListener\PasswordHasherListener;
use Symfony\Component\Form\Extension\PasswordHasher\Type\PasswordTypePasswordHasherExtension;
use Symfony\Component\Form\Extension\Validator\ValidatorExtension;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\Forms;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Validator\Validation;

final class UserResetPasswordCommandTest extends TestCase
{
    public function testExecute(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com');

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::once())->method('flush');

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['yes']);

        static::assertSame(Command::SUCCESS, $tester->execute([
            'identifier' => 'user@example.com',
            'password' => 'password123',
        ]));

        static::assertSame('hashed-password', $user->getPassword());
        static::assertStringContainsString('User "user@example.com" password has been reset successfully!', $tester->getDisplay());
    }

    public function testExecuteWithDeclinedConfirmation(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com');

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::never())->method('flush');

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['no']);

        static::assertSame(Command::SUCCESS, $tester->execute([
            'identifier' => 'user@example.com',
            'password' => 'password123',
        ]));

        static::assertStringNotContainsString('password has been reset successfully!', $tester->getDisplay());
    }

    public function testExecuteWithTooShortPassword(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com');

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::never())->method('flush');

        $tester = $this->createTester($entityManager, $user);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('[password]');

        $tester->execute([
            'identifier' => 'user@example.com',
            'password' => '123',
        ]);
    }

    public function testExecuteWithBlankPassword(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com');

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::never())->method('flush');

        $tester = $this->createTester($entityManager, $user);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('[password] This value should not be blank.');

        $tester->execute([
            'identifier' => 'user@example.com',
            'password' => '',
        ]);
    }

    private function createTester(EntityManagerInterface $entityManager, TestUser $user): CommandTester
    {
        $repository = $this->createMock(UserRepository::class);
        $repository->method('findOneByIdentifier')->willReturn($user);

        $command = new UserResetPasswordCommand($entityManager, $this->createFormFactory());
        $command->repository = $repository;

        return new CommandTester($command);
    }

    private function createFormFactory(): FormFactoryInterface
    {
        $passwordHasher = $this->createMock(UserPasswordHasherInterface::class);
        $passwordHasher->method('hashPassword')->willReturn('hashed-password');

        return Forms::createFormFactoryBuilder()
            ->addExtension(new ValidatorExtension(Validation::createValidator()))
            ->addTypeExtension(new PasswordTypePasswordHasherExtension(new PasswordHasherListener($passwordHasher)))
            ->addTypeExtension($this->createCsrfProtectionTypeExtension())
            ->addType(new RepeatedPasswordType())
            ->getFormFactory()
        ;
    }

    private function createCsrfProtectionTypeExtension(): AbstractTypeExtension
    {
        return new class extends AbstractTypeExtension {
            public static function getExtendedTypes(): iterable
            {
                return [FormType::class];
            }

            public function configureOptions(OptionsResolver $resolver): void
            {
                $resolver->setDefault('csrf_protection', false);
            }
        };
    }
}
