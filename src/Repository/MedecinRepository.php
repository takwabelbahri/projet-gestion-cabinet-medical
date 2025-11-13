<?php

namespace App\Repository;

use App\Entity\Medecin;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Medecin>
 */
class MedecinRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Medecin::class);
    }

    /**
     * Recherche les médecins par spécialité et/ou nom.
     * Si aucun filtre n'est fourni, retourne tous les médecins.
     */
    public function findByFilters(?string $specialite, ?string $nom): array
    {
        $qb = $this->createQueryBuilder('m');

        if ($specialite) {
            $qb->andWhere('m.specialite LIKE :specialite')
               ->setParameter('specialite', '%' . $specialite . '%');
        }

        if ($nom) {
            $qb->andWhere('m.nom LIKE :nom')
               ->setParameter('nom', '%' . $nom . '%');
        }

        return $qb->orderBy('m.nom', 'ASC')
                  ->getQuery()
                  ->getResult();
    }
}
