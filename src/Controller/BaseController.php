<?php

namespace App\Controller;

use App\Service\SiteDataService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class BaseController extends AbstractController
{
    protected SiteDataService $siteDataService;

    public function __construct(SiteDataService $siteDataService)
    {
        $this->siteDataService = $siteDataService;
    }

    /**
     * Get a configuration value by key
     *
     * @param string $key The configuration key (dot notation supported)
     * @param mixed $default Default value if key not found
     * @return mixed
     */
    protected function getConfig(string $key, $default = null)
    {
        return $this->siteDataService->get($key, $default);
    }

    protected function renderWithFooterData(string $view, array $parameters = [], Response $response = null): Response
    {
        try {
            // Get footer data from the service
            $footerData = $this->siteDataService->getFooterData();
            
            // Merge with any existing parameters
            $parameters = array_merge($parameters, $footerData);
            
            // Render the template with all parameters
            return parent::render($view, $parameters, $response);
            
        } catch (\Exception $e) {
            // Log the error and render without footer data
            error_log('Error in renderWithFooterData: ' . $e->getMessage());
            return parent::render($view, $parameters, $response);
        }
    }
}