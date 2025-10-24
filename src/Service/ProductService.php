<?php

namespace App\Service;

use App\Repository\ProductRepository;

class ProductService
{
    private ProductRepository $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    public function getAllCategories(): array
    {
        return $this->productRepository->findDistinctCategories();
    }

    public function getProductsByCategory(string $category): array
    {
        return $this->productRepository->findByCategory($category);
    }
}
