<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Command;

use PHPUnit\Framework\TestCase;
use Siganushka\UserBundle\Repository\UserRepository;
use Siganushka\UserBundle\Tests\Fixtures\TestUser;
use Siganushka\UserBundle\Tests\Fixtures\TestUserCommand;
use Symfony\Component\Console\Input\InputInterface;

final class UserCommandTraitTest extends TestCase
{
    public function testGetUserByArgument(): void
    {
        $user = new TestUser();
        $subject = $this->createSubject($user);

        static::assertSame($user, $subject->getUserByArgument($this->createInput('user@example.com')));
    }

    public function testGetUserByArgumentWithNonStringIdentifier(): void
    {
        $subject = $this->createSubject();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('[identifier] The value must be a string.');

        $subject->getUserByArgument($this->createInput(null));
    }

    public function testGetUserByArgumentWithMissingUser(): void
    {
        $subject = $this->createSubject();

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('[identifier] User with value "missing@example.com" not found.');

        $subject->getUserByArgument($this->createInput('missing@example.com'));
    }

    private function createSubject(?TestUser $user = null): TestUserCommand
    {
        $repository = $this->createMock(UserRepository::class);
        $repository->method('findOneByIdentifier')->willReturn($user);

        $subject = new TestUserCommand();
        $subject->repository = $repository;

        return $subject;
    }

    private function createInput(mixed $identifier): InputInterface
    {
        $input = $this->createMock(InputInterface::class);
        $input->method('getArgument')->with('identifier')->willReturn($identifier);

        return $input;
    }
}
