<?php

namespace App\Repository;

use App\Entity\About;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\NonUniqueResultException;
use Doctrine\Persistence\ManagerRegistry;

class AboutRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, About::class);
    }

    /**
     * Trouve la page "À propos" par son slug avec fallback
     * 
     * @param bool $createIfNotFound Crée une entité par défaut si true (pour dev)
     * @return About|null
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    public function findAboutPage(bool $createIfNotFound = false): ?About
    {
        try {
            $about = $this->createQueryBuilder('a')
                ->where('a.slug = :slug OR a.isDefault = true')
                ->setParameter('slug', 'a-propos')
                ->orderBy('a.isDefault', 'ASC') // Préfère le slug spécifique
                ->setMaxResults(1)
                ->getQuery()
                ->getOneOrNullResult();

            if (!$about && $createIfNotFound && $_ENV['APP_ENV'] === 'dev') {
                return $this->createDefaultAbout();
            }

            return $about;
        } catch (NonUniqueResultException $e) {
            // Log l'erreur si besoin
            return null;
        }
    }

    /**
     * Crée une entrée "À propos" par défaut
     * 
     * @return About
     * @throws \Doctrine\ORM\ORMException
     * @throws \Doctrine\ORM\OptimisticLockException
     */
    private function createDefaultAbout(): About
    {
        $about = new About();
        $about->setTitle('À propos de nous');
        $about->setSlug('a-propos');
        $about->setDescription('<p>Nous sommes une entreprise passionnée par...</p>');
        $about->setImage('default-about.jpg');
        $about->setIsDefault(true);

        $em = $this->getEntityManager();
        $em->persist($about);
        $em->flush();

        return $about;
    }

    /**
     * Trouve ou crée la page "À propos" (pour usage dans le contrôleur)
     */
    public function findOrCreateAboutPage(): About
    {
        return $this->findAboutPage() ?? $this->createDefaultAbout();
    }
}