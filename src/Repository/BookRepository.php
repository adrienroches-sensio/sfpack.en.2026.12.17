<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function save(Book $book): void
    {
        $this->getEntityManager()->persist($book);
        $this->getEntityManager()->flush();
    }

    public function retrieveAllBooks(): array
    {
        return $this->createQueryBuilder('b')
            ->addSelect('a', 'b', 'g')
            ->leftJoin('b.authors', 'a')
            ->leftJoin('b.genres', 'g')
            ->getQuery()
            ->getResult();
    }
}
