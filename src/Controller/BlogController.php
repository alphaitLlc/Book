<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BlogController extends BaseController
{
    #[Route('/blog', name: 'app_blog')]
    public function index(): Response
    {
        // Données factices pour les articles de blog (à remplacer par une vraie source de données)
        $articles = [
            [
                'id' => 1,
                'title' => 'Comment bien démarrer avec Symfony',
                'excerpt' => 'Découvrez comment bien démarrer avec le framework PHP Symfony.',
                'image' => 'blog-1.png',
                'date' => new \DateTime('2025-07-15'),
                'author' => 'Jean Dupont',
                'category' => 'Développement'
            ],
            [
                'id' => 2,
                'title' => 'Les bonnes pratiques du développement web',
                'excerpt' => 'Apprenez les meilleures pratiques pour un développement web de qualité.',
                'image' => 'blog-2.png',
                'date' => new \DateTime('2025-07-10'),
                'author' => 'Marie Martin',
                'category' => 'Web'
            ],
            [
                'id' => 3,
                'title' => 'Optimisation des performances',
                'excerpt' => 'Techniques avancées pour optimiser les performances de votre application.',
                'image' => 'blog-3.png',
                'date' => new \DateTime('2025-07-05'),
                'author' => 'Pierre Durand',
                'category' => 'Performance'
            ],
            [
                'id' => 4,
                'title' => 'Sécurité des applications web',
                'excerpt' => 'Les bonnes pratiques pour sécuriser vos applications web contre les attaques courantes.',
                'image' => 'blog-4.png',
                'date' => new \DateTime('2025-06-28'),
                'author' => 'Sophie Lambert',
                'category' => 'Sécurité'
            ],
        ];

        return $this->renderWithFooterData('blog/index.html.twig', [
            'articles' => $articles,
            'page_title' => 'Notre Blog',
            'meta_description' => 'Découvrez nos derniers articles sur le développement web, les bonnes pratiques et les tendances actuelles.'
        ]);
    }

    #[Route('/blog/{slug}', name: 'app_blog_show')]
    public function show(string $slug): Response
    {
        // Ici, vous pourriez récupérer un article spécifique par son slug
        // Pour l'instant, nous allons rediriger vers la liste des articles
        return $this->redirectToRoute('app_blog');
    }
}
