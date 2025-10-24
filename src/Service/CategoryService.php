<?php

namespace App\Service;

use App\Repository\CategoryRepository;
use App\Repository\ProductRepository;
use App\Entity\Category;
use Symfony\Component\String\Slugger\SluggerInterface;

class CategoryService
{
    private CategoryRepository $categoryRepository;
    private ProductRepository $productRepository;
    private SluggerInterface $slugger;

    public function __construct(
        CategoryRepository $categoryRepository,
        ProductRepository $productRepository,
        SluggerInterface $slugger
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->productRepository = $productRepository;
        $this->slugger = $slugger;
    }

    /**
     * Retourne toutes les catégories
     *
     * @return array<Category>
     */
    public function getAllCategories(): array
    {
        return $this->categoryRepository->findAll();
    }

    /**
     * Retourne une catégorie par son ID
     */
    public function getCategoryById(int $id): ?Category
    {
        return $this->categoryRepository->find($id);
    }

    /**
     * Retourne une catégorie par son nom
     */
    public function getCategoryByName(string $name): ?Category
    {
        return $this->categoryRepository->findOneBy(['name' => $name]);
    }

    /**
     * Retourne une catégorie par son slug
     */
    public function findOneBySlug(string $slug): ?Category
    {
        return $this->categoryRepository->findOneBy(['slug' => $slug]);
    }

    /**
     * Retourne les produits d'une catégorie par son nom
     */
    public function getProductsByCategory(string $categoryName): array
    {
        $category = $this->getCategoryByName($categoryName);
        if (!$category) {
            return [];
        }
        
        return $category->getProducts()->toArray();
    }

    /**
     * Retourne les produits d'une catégorie par son slug
     */
    public function getProductsByCategorySlug(string $slug): array
    {
        $category = $this->findOneBySlug($slug);
        if (!$category) {
            return [];
        }
        
        return $category->getProducts()->toArray();
    }

    /**
     * Crée ou met à jour une catégorie avec un slug généré automatiquement
     */
    public function saveCategory(Category $category, bool $flush = true): void
    {
        // Génère le slug si nécessaire
        if (empty($category->getSlug()) || $category->getSlug() !== $this->slugger->slug($category->getName())->lower()) {
            $category->setSlug($this->slugger->slug($category->getName())->lower());
        }
        
        $this->categoryRepository->save($category, $flush);
    }
}
