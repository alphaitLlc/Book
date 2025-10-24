<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends BaseController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(): Response
    {
        // Get contact information from config
        $contactInfo = $this->getConfig('contact_info', []);
        
        // Use renderWithFooterData instead of render
        return $this->renderWithFooterData('contact/index.html.twig', [
            'page_title' => 'Contactez-nous',
            'meta_description' => 'Prenez contact avec notre équipe pour toute question ou information supplémentaire.',
            'contact_info' => $contactInfo
        ]);
    }
}
