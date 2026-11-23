<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Command;

use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Command\UserDeleteCommand;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class UserDeleteCommandTest extends TestCase
{
    public function testExecute(): void
    {
        $user = $this->createUser();

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::once())->method('remove')->with($user);
        $entityManager->expects(static::once())->method('flush');

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['yes']);

        static::assertSame(Command::SUCCESS, $tester->execute(['identifier' => 'user@example.com']));
        static::assertStringContainsString('The user "user@example.com" has been deleted successfully!', $tester->getDisplay());
    }

    public function testExecuteWithDeclinedConfirmation(): void
    {
        $user = $this->createUser();

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::never())->method('remove');
        $entityManager->expects(static::never())->method('flush');

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['no']);

        static::assertSame(Command::SUCCESS, $tester->execute(['identifier' => 'user@example.com']));
    }

    public function testExecuteWrapsDeleteException(): void
    {
        $user = $this->createUser();

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->method('remove')->willThrowException(new \RuntimeException('foreign key constraint'));

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['yes']);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Unable to delete user "user@example.com" (foreign key constraint).');

        $tester->execute(['identifier' => 'user@example.com']);
    }

    public function testExecuteWithMissingUser(): void
    {
        $entityManager = $this->createMock(EntityManagerInterface::class);

        $tester = $this->createTester($entityManager, null);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('[identifier] User with value "missing@example.com" not found.');

        $tester->execute(['identifier' => 'missing@example.com']);
    }

    private function createTester(EntityManagerInterface $entityManager, ?TestUser $user): CommandTester
    {
        $repository = $this->createMock(UserRepository::class);
        $repository->method('findOneByIdentifier')->willReturn($user);

        $command = new UserDeleteCommand($entityManager);
        $command->repository = $repository;

        return new CommandTester($command);
    }

    private function createUser(): TestUser
    {
        return (new TestUser())->setIdentifier('user@example.com')->setPassword('hashed-password');
    }
}
