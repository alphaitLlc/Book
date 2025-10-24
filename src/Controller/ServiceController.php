<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ServiceController extends BaseController
{
    #[Route('/services', name: 'app_services')]
    public function index(): Response
    {
        // Get services list from config
        $services = $this->getConfig('services', []);
        
        // Use renderWithFooterData instead of render
        return $this->renderWithFooterData('service/index.html.twig', [
            'page_title' => 'Nos Services',
            'meta_description' => 'Découvrez nos services professionnels conçus pour répondre à vos besoins spécifiques.',
            'services' => $services
        ]);
    }
}
