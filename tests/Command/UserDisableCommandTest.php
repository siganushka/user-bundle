<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Command;

use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Command\UserDisableCommand;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;

final class UserDisableCommandTest extends TestCase
{
    public function testExecute(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com')->setEnabled(true);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::once())->method('flush');

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['yes']);

        static::assertSame(Command::SUCCESS, $tester->execute(['identifier' => 'user@example.com']));
        static::assertFalse($user->isEnabled());
        static::assertStringContainsString('User "user@example.com" has been disabled!', $tester->getDisplay());
    }

    public function testExecuteWithDeclinedConfirmation(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com')->setEnabled(true);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::never())->method('flush');

        $tester = $this->createTester($entityManager, $user);
        $tester->setInputs(['no']);

        static::assertSame(Command::SUCCESS, $tester->execute(['identifier' => 'user@example.com']));
        static::assertTrue($user->isEnabled());
    }

    public function testExecuteWithAlreadyDisabledUser(): void
    {
        $user = (new TestUser())->setIdentifier('user@example.com')->setEnabled(false);

        $entityManager = $this->createMock(EntityManagerInterface::class);
        $entityManager->expects(static::never())->method('flush');

        $tester = $this->createTester($entityManager, $user);

        static::assertSame(Command::SUCCESS, $tester->execute(['identifier' => 'user@example.com']));
        static::assertStringContainsString('User "user@example.com" has already been disabled (Nothing was done)!', $tester->getDisplay());
    }

    private function createTester(EntityManagerInterface $entityManager, TestUser $user): CommandTester
    {
        $repository = $this->createMock(UserRepository::class);
        $repository->method('findOneByIdentifier')->willReturn($user);

        $command = new UserDisableCommand($entityManager);
        $command->repository = $repository;

        return new CommandTester($command);
    }
}
