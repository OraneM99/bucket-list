<?php

namespace App\Repository;

use App\Entity\Comment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class CommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Comment::class);
    }

    /**
     * Récupère tous les commentaires d'un souhait, triés par date de création descendante.
     *
     * @param int $wishId
     * @return Comment[]
     */
    public function findByWishId(int $wishId): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.wish = :wishId')
            ->setParameter('wishId', $wishId)
            ->orderBy('c.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
