<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NopageController extends BaseController
{
    #[Route('/erreur-404', name: 'app_nopage')]
    public function index(): Response
    {
        // Renvoyer une réponse 404
        $response = $this->render('nopage/index.html.twig', array_merge([
            'page_title' => 'Page non trouvée',
            'meta_description' => 'La page que vous recherchez semble introuvable ou a été déplacée.',
            'error_code' => 404,
            'error_message' => 'Désolé, la page que vous recherchez est introuvable.'
        ], $this->getFooterData()));
        
        $response->setStatusCode(Response::HTTP_NOT_FOUND);
        return $response;
    }
}
