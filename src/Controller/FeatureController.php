<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class FeatureController extends BaseController
{
    #[Route('/features', name: 'app_features')]
    public function index(): Response
    {
        // Récupérer la liste des fonctionnalités depuis la configuration
        $features = [
            [
                'title' => 'Interface intuitive',
                'description' => 'Une interface utilisateur moderne et facile à utiliser pour une expérience optimale.',
                'icon' => 'fa-tachometer-alt',
                'delay' => '0.1s'
            ],
            [
                'title' => 'Sécurité renforcée',
                'description' => 'Protection avancée de vos données avec des protocoles de sécurité de pointe.',
                'icon' => 'fa-shield-alt',
                'delay' => '0.3s'
            ],
            [
                'title' => 'Support 24/7',
                'description' => 'Une équipe de support dédiée disponible à tout moment pour vous aider.',
                'icon' => 'fa-headset',
                'delay' => '0.5s'
            ],
            [
                'title' => 'Mises à jour régulières',
                'description' => 'Des améliorations continues pour une expérience toujours plus performante.',
                'icon' => 'fa-sync',
                'delay' => '0.7s'
            ]
        ];
        
        return $this->renderWithFooterData('feature/index.html.twig', [
            'page_title' => 'Nos Fonctionnalités',
            'meta_description' => 'Découvrez les fonctionnalités avancées qui rendent notre solution unique et efficace.',
            'features' => $features
        ]);
    }
}
