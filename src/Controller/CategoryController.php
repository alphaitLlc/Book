<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\CategoryRepository;
use App\Entity\Category;

final class CategoryController extends AbstractController
{
    public function __construct(
        private CategoryRepository $categoryRepository
    ) {
    }

    #[Route('/category', name: 'app_category')]
    public function index(): Response
    {
        $categories = $this->categoryRepository->findAll();
        
        return $this->render('category/index.html.twig', [
            'categories' => $categories,
        ]);
    }

    #[Route('/category/create', name: 'app_category_create')]
    public function create(): Response
    {
        $category = new Category();
        $category->setName('Category 1');
        $category->setDescription('Description 1');
        
        $this->categoryRepository->add($category, true);
        
        return $this->redirectToRoute('app_category');
    }

    #[Route('/category/{id}', name: 'app_category_show')]
    public function show(int $id): Response
    {
        $category = $this->categoryRepository->find($id);
        
        if (!$category) {
            throw $this->createNotFoundException('Category not found');
        }
        
        return $this->render('category/show.html.twig', [
            'category' => $category,
        ]);
    }

    #[Route('/category/delete/{id}', name: 'app_category_delete', methods: ['POST'])]
    public function delete(int $id): Response 
    {
        $category = $this->categoryRepository->find($id);
        
        if (!$category) {
            throw $this->createNotFoundException('Category not found');
        }
        
        $this->categoryRepository->remove($category, true);
        
        $this->addFlash('success', 'Category deleted successfully');
        return $this->redirectToRoute('app_category');
    }
}