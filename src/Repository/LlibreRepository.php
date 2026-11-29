<?php

namespace App\Repository;

use App\Entity\Llibre;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * Consultes de l'entitat Llibre. Hereta find(), findAll(), findBy() i findOneBy().
 *
 * @extends ServiceEntityRepository<Llibre>
 */
class LlibreRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Llibre::class);
    }
}
