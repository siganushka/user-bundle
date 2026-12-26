<?php

declare(strict_types=1);

namespace Siganushka\UserBundle\Controller;

use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\PaginatorInterface;
use Siganushka\GenericBundle\Dto\PageQueryDto;
use Siganushka\UserBundle\Dto\UserQueryDto;
use Siganushka\UserBundle\Entity\AbstractUser;
use Siganushka\UserBundle\Form\UserType;
use Siganushka\UserBundle\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryString;

class UserController extends AbstractController
{
    public function __construct(private readonly UserRepository $repository)
    {
    }

    public function getCollection(PaginatorInterface $paginator, PageQueryDto $page, #[MapQueryString] UserQueryDto $dto): Response
    {
        $qb = $this->repository->createQueryBuilderWithQueryDto('u', $dto);
        $query = $this->repository->prepareQuery($qb->getQuery());

        $pagination = $paginator->paginate($query, $page->page, $page->size);

        return $this->json($pagination, context: [
            'groups' => ['user.collection'],
        ]);
    }

    public function postCollection(Request $request, EntityManagerInterface $entityManager): Response
    {
        $entity = $this->repository->createNew();

        $form = $this->createForm(UserType::class, $entity);
        $form->submit($request->getPayload()->all());

        if (!$form->isValid()) {
            return $this->json($form, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $entityManager->persist($entity);
        $entityManager->flush();

        return $this->json($entity, Response::HTTP_CREATED, context: [
            'groups' => ['user.item'],
        ]);
    }

    public function getItem(AbstractUser $entity): Response
    {
        return $this->json($entity, context: [
            'groups' => ['user.item'],
        ]);
    }

    public function putItem(Request $request, EntityManagerInterface $entityManager, AbstractUser $entity): Response
    {
        $form = $this->createForm(UserType::class, $entity);
        $form->submit($request->getPayload()->all(), !$request->isMethod('PATCH'));

        if (!$form->isValid()) {
            return $this->json($form, Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        $entityManager->flush();

        return $this->json($entity, context: [
            'groups' => ['user.item'],
        ]);
    }

    public function deleteItem(EntityManagerInterface $entityManager, AbstractUser $entity): Response
    {
        $entityManager->remove($entity);
        $entityManager->flush();

        return new Response(status: Response::HTTP_NO_CONTENT);
    }

    public function getLogins(PaginatorInterface $paginator, PageQueryDto $page, AbstractUser $entity): Response
    {
        $pagination = $paginator->paginate($entity->getLogins(), $page->page, $page->size);

        return $this->json($pagination, context: [
            'groups' => ['user_login.collection'],
        ]);
    }
}
