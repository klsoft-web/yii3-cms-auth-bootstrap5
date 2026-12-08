<?php

namespace Klsoft\Yii3CmsAuthBootstrap5\Data\User;

use Doctrine\ORM\EntityManagerInterface;
use Klsoft\Yii3CmsEntities\Data\Entities\User;

/** @api*/
final readonly class UserRepository implements UserRepositoryInterface
{
    public function __construct(private EntityManagerInterface $entityManager) {}

    #[\Override]
    public function save(User $user): void
    {
        $this->entityManager->persist($user);
        $this->entityManager->flush();
    }

    #[\Override]
    public function find(int $id): ?User
    {
        return $this->entityManager->find(User::class, $id);
    }

    #[\Override]
    public function findByName(string $name): ?User
    {
        /** @var User|null $user */
        $user = $this->entityManager->createQueryBuilder()
            ->select('u')
            ->from(User::class, 'u')
            ->where('u.name = :name')
            ->setParameter('name', $name)
            ->getQuery()
            ->getOneOrNullResult();

        return $user;
    }
}
