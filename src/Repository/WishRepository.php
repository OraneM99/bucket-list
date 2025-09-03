<?php

namespace App\Repository;

use App\Entity\Wish;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Wish>
 *
 * @method Wish|null find($id, $lockMode = null, $lockVersion = null)
 * @method Wish|null findOneBy(array $criteria, array $orderBy = null)
 * @method Wish[]    findAll()
 * @method Wish[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class WishRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Wish::class);
    }

    public function findSeriesWithQueryBuilder(int $offset, int $nbPerPage, bool $count = false, ?string $sort = null, ?string $search = null): array
    {
        $qb = $this->createQueryBuilder('w');

        if ($search) {
            $qb->andWhere('w.title LIKE :search')
                ->setParameter('search', '%' . $search . '%');
        }

        if ($count === true) {
            return $qb->select('count(w.id)')->getQuery()->getOneOrNullResult();
        }

        $allowedSorts = ['title', 'createdAt', 'modifiedAt', 'author'];

        if ($sort && in_array($sort, $allowedSorts)) {
            $qb->orderBy('w.' . $sort, 'ASC');
        } elseif ($sort === 'category') {
            $qb->leftJoin('w.category', 'c')
                ->orderBy('c.name', 'ASC');
        } else {
            $qb->orderBy('w.title', 'ASC');
        }

        return $qb->setFirstResult($offset)
            ->setMaxResults($nbPerPage)
            ->getQuery()
            ->getResult();
    }


    public function save(Wish $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Wish $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return Wish[] Returns an array of Wish objects
     */
    public function findAllOrderByDate(): array
    {
        return $this->createQueryBuilder('w')
            ->orderBy('w.dateCreated', 'DESC')
            ->setMaxResults(100)
            ->getQuery()
            ->getResult()
            ;
    }

//    public function findOneBySomeField($value): ?Wish
//    {
//        return $this->createQueryBuilder('w')
//            ->andWhere('w.exampleField = :val')
//            ->setParameter('val', $value)
//            ->getQuery()
//            ->getOneOrNullResult()
//        ;
//    }
}
