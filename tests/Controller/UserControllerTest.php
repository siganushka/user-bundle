<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Tests\Controller;

use Doctrine\ORM\Query;
use Doctrine\ORM\QueryBuilder;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;
use PHPUnit\Framework\TestCase;
use Siganushka\GenericBundle\Dto\PageQueryDto;
use Siganushka\UserBundle\Controller\UserController;
use Siganushka\UserBundle\Dto\UserQueryDto;
use Siganushka\UserBundle\Repository\UserRepository;
use Symfony\Component\DependencyInjection\Container;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

final class UserControllerTest extends TestCase
{
    public function testGetCollection(): void
    {
        $dto = new UserQueryDto(identifier: 'foo');
        $page = new PageQueryDto(2, 15);
        $query = $this->createMock(Query::class);
        $qb = $this->createMock(QueryBuilder::class);
        $pagination = $this->createMock(PaginationInterface::class);

        $repository = $this->createMock(UserRepository::class);
        $repository->expects(static::once())
            ->method('createQueryBuilderWithQueryDto')
            ->with('u', $dto)
            ->willReturn($qb)
        ;
        $repository->expects(static::once())
            ->method('prepareQuery')
            ->with($query)
            ->willReturn($query)
        ;

        $qb->expects(static::once())->method('getQuery')->willReturn($query);

        $paginator = $this->createMock(PaginatorInterface::class);
        $paginator->expects(static::once())
            ->method('paginate')
            ->with($query, 2, 15)
            ->willReturn($pagination)
        ;

        $serializer = new class {
            public array $context = [];

            public function serialize(mixed $data, string $format, array $context = []): string
            {
                $this->context = $context;

                return '{"items":[]}';
            }
        };

        $container = new Container();
        $container->set('serializer', $serializer);

        $controller = new UserController($repository);
        $controller->setContainer($container);

        $response = $controller->getCollection($paginator, $page, $dto);

        static::assertInstanceOf(JsonResponse::class, $response);
        static::assertSame(Response::HTTP_OK, $response->getStatusCode());
        static::assertSame('{"items":[]}', $response->getContent());
        static::assertSame(['user.collection'], $serializer->context['groups'] ?? null);
    }
}
