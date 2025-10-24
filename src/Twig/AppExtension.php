<?php

namespace App\Twig;

use App\Service\SiteDataService;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    private SiteDataService $siteDataService;

    public function __construct(SiteDataService $siteDataService)
    {
        $this->siteDataService = $siteDataService;
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('get_footer_data', [$this, 'getFooterData']),
        ];
    }

    public function getFooterData(): array
    {
        return $this->siteDataService->getFooterData();
    }
}
