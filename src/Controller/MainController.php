<?php

namespace App\Controller;

use App\Service\CategoryService;
use App\Service\SiteDataService;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MainController extends BaseController
{
    private CategoryService $categoryService;

    public function __construct(CategoryService $categoryService, SiteDataService $siteDataService)
    {
        parent::__construct($siteDataService);
        $this->categoryService = $categoryService;
    }

    #[Route('/', name: 'app_main')]
    public function index(): Response
    {
        $homeData = $this->siteDataService->getHomeData();
        $categories = $this->categoryService->getAllCategories();

        return $this->renderWithFooterData('main/index.html.twig', [
            'page_title' => 'Accueil',
            'categories' => $categories,
            'meta_description' => 'Découvrez notre sélection de livres exceptionnels pour tous les goûts et tous les âges.',
            'hero' => $homeData['hero'] ?? [],
            'features_section' => $homeData['features'] ?? []
        ]);
    }

    #[Route('/categorie/{slug}', name: 'app_product_by_category')]
    public function productByCategory(string $slug): Response
    {
        $products = $this->categoryService->getProductsByCategorySlug($slug);
        $category = $this->categoryService->findOneBySlug($slug);

        if (!$category) {
            throw $this->createNotFoundException('Catégorie non trouvée');
        }

        return $this->renderWithFooterData('main/product_by_cat.html.twig', [
            'category' => $category->getName(),
            'products' => $products
        ]);
    }

    #[Route('/404', name: 'app_not_found')]
    public function notFound(): Response
    {
        return $this->render('errors/404.html.twig', [], new Response('', 404));
    }
}
