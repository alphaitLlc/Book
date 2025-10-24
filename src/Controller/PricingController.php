<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PricingController extends BaseController
{
    #[Route('/pricing', name: 'app_pricing')]
    public function index(): Response
    {
        // Données factices pour les offres tarifaires
        $pricingPlans = [
            [
                'name' => 'Basique',
                'price' => 19.99,
                'period' => 'par mois',
                'features' => [
                    '5 projets actifs',
                    '10 Go de stockage',
                    'Support par email',
                    'Mises à jour de base'
                ],
                'popular' => false
            ],
            [
                'name' => 'Professionnel',
                'price' => 49.99,
                'period' => 'par mois',
                'features' => [
                    '20 projets actifs',
                    '50 Go de stockage',
                    'Support prioritaire',
                    'Mises à jour premium',
                    'Accès aux nouvelles fonctionnalités'
                ],
                'popular' => true
            ],
            [
                'name' => 'Entreprise',
                'price' => 99.99,
                'period' => 'par mois',
                'features' => [
                    'Projets illimités',
                    'Stockage illimité',
                    'Support 24/7',
                    'Mises à jour premium',
                    'Accès aux nouvelles fonctionnalités',
                    'Configuration personnalisée'
                ],
                'popular' => false
            ]
        ];
        
        return $this->renderWithFooterData('pricing/index.html.twig', [
            'page_title' => 'Nos Tarifs',
            'meta_description' => 'Découvrez nos offres tarifaires adaptées à tous les besoins, des particuliers aux grandes entreprises.',
            'pricing_plans' => $pricingPlans
        ]);
    }
}
