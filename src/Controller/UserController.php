<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Controller;

use Doctrine\ORM\QueryBuilder;
use Knp\Component\Pager\PaginatorInterface;
use Siganushka\GenericBundle\Controller\Crud\DeleteItemTrait;
use Siganushka\GenericBundle\Controller\Crud\GetCollectionTrait;
use Siganushka\GenericBundle\Controller\Crud\GetItemTrait;
use Siganushka\GenericBundle\Controller\Crud\PostCollectionTrait;
use Siganushka\GenericBundle\Controller\Crud\PutItemTrait;
use Siganushka\UserBundle\Dto\UserQueryDto;
use Siganushka\UserBundle\Entity\AbstractUser;
use Siganushka\UserBundle\Form\UserType;
use Siganushka\UserBundle\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/users')]
class UserController extends AbstractController
{
    use GetCollectionTrait;
    use PostCollectionTrait;
    use GetItemTrait;
    use PutItemTrait;
    use DeleteItemTrait;

    public function __construct(private readonly UserRepository $repository)
    {
        $this->configureCrud(
            entityName: $repository->getClassName(),
            entityForm: UserType::class,
            queryDtoClass: UserQueryDto::class,
        );
    }

    protected function createEntityQueryBuilder(UserQueryDto $dto): QueryBuilder
    {
        return $this->repository->createQueryBuilderFromDto('u', $dto);
    }

    #[Route('/{id<\d+>}/logins', methods: 'GET')]
    public function getLogins(PaginatorInterface $paginator, AbstractUser $entity): Response
    {
        $pagination = $paginator->paginate($entity->getLogins());

        return $this->json($pagination, context: [
            'groups' => ['user_login.collection'],
        ]);
    }
}
