<?php

namespace App\Repository;

use App\Entity\Category;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\EntityManagerInterface;

/**
 * @extends ServiceEntityRepository<Category>
 *
 * @method Category|null find($id, $lockMode = null, $lockVersion = null)
 * @method Category|null findOneBy(array $criteria, array $orderBy = null)
 * @method Category[]    findAll()
 * @method Category[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CategoryRepository extends ServiceEntityRepository
{
    private EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Category::class);
        $this->entityManager = $entityManager;
    }

    /**
     * Retourne toutes les catégories
     *
     * @return Category[]
     */
    public function findAllCategories(): array
    {
        return $this->findBy([], ['name' => 'ASC']);
    }

    /**
     * Retourne une catégorie par son nom
     */
    public function findOneByName(string $name): ?Category
    {
        return $this->findOneBy(['name' => $name]);
    }

    /**
     * Retourne une catégorie par son slug
     */
    public function findOneBySlug(string $slug): ?Category
    {
        return $this->findOneBy(['slug' => $slug]);
    }

    /**
     * Retourne une catégorie par son id
     */
    public function findOneById(int $id): ?Category
    {
        return $this->find($id);
    }

    /**
     * Sauvegarde une catégorie en base de données
     */
    public function save(Category $category, bool $flush = true): void
    {
        $this->entityManager->persist($category);
        
        if ($flush) {
            $this->entityManager->flush();
        }
    }

    /**
     * Supprime une catégorie de la base de données
     */
    public function remove(Category $category, bool $flush = true): void
    {
        $this->entityManager->remove($category);
        
        if ($flush) {
            $this->entityManager->flush();
        }
    }
}
