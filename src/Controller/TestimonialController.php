<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TestimonialController extends BaseController
{
    #[Route('/temoignages', name: 'app_testimonial')]
    public function index(): Response
    {
        // Données factices pour les témoignages
        $testimonials = [
            [
                'name' => 'Jean Dupont',
                'location' => 'CEO, Entreprise XYZ',
                'content' => 'Service exceptionnel ! Notre entreprise a considérablement amélioré sa productivité grâce à cette solution.',
                'image' => 'testimonial-1.jpg',
                'rating' => 5
            ],
            [
                'name' => 'Marie Martin',
                'location' => 'Responsable Marketing, ABC Corp',
                'content' => 'Une équipe réactive et professionnelle. Je recommande vivement leurs services.',
                'image' => 'testimonial-2.jpg',
                'rating' => 4
            ],
            [
                'name' => 'Pierre Durand',
                'location' => 'Directeur Technique, 123 Technologies',
                'content' => 'Solution technique solide avec un excellent rapport qualité-prix. Support réactif et compétent.',
                'image' => 'testimonial-3.jpg',
                'rating' => 5
            ]
        ];
        
        return $this->renderWithFooterData('testimonial/index.html.twig', [
            'page_title' => 'Témoignages Clients',
            'meta_description' => 'Découvrez ce que nos clients disent de nos services et de leur expérience avec notre entreprise.',
            'testimonials' => $testimonials
        ]);
    }
}
