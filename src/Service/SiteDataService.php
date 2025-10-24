<?php

namespace App\Service;

use Symfony\Component\Yaml\Yaml;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Filesystem\Exception\FileNotFoundException;

class SiteDataService
{
    private array $siteData;
    private UrlGeneratorInterface $urlGenerator;
    private string $projectDir;

    public function __construct(UrlGeneratorInterface $urlGenerator, string $projectDir)
    {
        $this->urlGenerator = $urlGenerator;
        $this->projectDir = $projectDir;
        
        // Debug: Check if file exists
        $configFile = $this->projectDir . '/config/site_data.yaml';
        if (!file_exists($configFile)) {
            throw new FileNotFoundException(sprintf('The file "%s" does not exist', $configFile));
        }
        
        // Load site data
        $this->siteData = Yaml::parseFile($configFile) ?? [];
        
        // Debug: Check if required keys exist
        if (!isset($this->siteData['footer_links'])) {
            throw new \RuntimeException('Missing required "footer_links" key in site_data.yaml');
        }
    }

    /**
     * Récupère les données de la page d'accueil
     */
    public function getHomeData(): array
    {
        if (empty($this->siteData)) {
            throw new \RuntimeException('No site data loaded');
        }

        // Récupérer les données de la page d'accueil avec des valeurs par défaut
        return [
            'hero' => $this->siteData['home_page']['hero'] ?? [
                'title' => 'Bienvenue sur notre plateforme',
                'subtitle' => 'Découvrez notre sélection de produits exceptionnels',
                'cta_text' => 'Découvrir',
                'cta_link' => $this->urlGenerator->generate('app_services'),
                'image' => '/images/hero-bg.jpg'
            ],
            'features' => $this->siteData['home_page']['features'] ?? [
                'title' => 'Pourquoi nous choisir ?',
                'subtitle' => 'Découvrez nos avantages',
                'items' => [
                    [
                        'icon' => 'fa-star',
                        'title' => 'Qualité Premium',
                        'description' => 'Des produits de haute qualité sélectionnés avec soin'
                    ],
                    [
                        'icon' => 'fa-truck',
                        'title' => 'Livraison Rapide',
                        'description' => 'Expédition sous 24/48h ouvrées'
                    ],
                    [
                        'icon' => 'fa-headset',
                        'title' => 'Support 24/7',
                        'description' => 'Une équipe à votre écoute pour vous accompagner'
                    ]
                ]
            ]
        ];
    }

    /**
     * Récupère les données du footer avec les URLs générées
     */
    public function getFooterData(): array
    {
        if (empty($this->siteData)) {
            throw new \RuntimeException('No site data loaded');
        }

        try {
            // Récupérer les données brutes du fichier de configuration
            $rawFooterLinks = $this->siteData['footer_links'] ?? [];
            $contactInfo = $this->siteData['contact_info'] ?? [];
            $socialLinks = $this->siteData['social_links'] ?? [];

            // Formater les liens du footer selon la structure attendue par le template
            $formattedFooterLinks = [];
            
            // Parcourir chaque section de liens (company, quick_links, services, etc.)
            foreach ($rawFooterLinks as $sectionName => $sectionData) {
                if (!is_array($sectionData) || !isset($sectionData['title']) || !isset($sectionData['links'])) {
                    continue;
                }

                $sectionLinks = [];
                foreach ($sectionData['links'] as $link) {
                    if (is_array($link) && isset($link['url'])) {
                        $url = $link['url'];
                        
                        // Si c'est une route Symfony, on la génère
                        if (is_string($url) && !filter_var($url, FILTER_VALIDATE_URL)) {
                            try {
                                $url = $this->urlGenerator->generate($url);
                            } catch (\Exception $e) {
                                $url = '#';
                            }
                        }
                        
                        $sectionLinks[] = [
                            'text' => $link['text'] ?? '',
                            'url' => $url
                        ];
                    }
                }

                $formattedFooterLinks[] = [
                    'title' => $sectionData['title'],
                    'links' => $sectionLinks
                ];
            }

            // Formater les informations de contact
            $formattedContactInfo = [];
            foreach ($contactInfo as $contact) {
                $formattedContact = [
                    'icon' => $contact['icon'] ?? 'info-circle',
                    'text' => $contact['text'] ?? ''
                ];

                if (isset($contact['url'])) {
                    $formattedContact['url'] = $contact['url'];
                }

                $formattedContactInfo[] = $formattedContact;
            }

            // Formater les liens sociaux
            $formattedSocialLinks = [];
            foreach ($socialLinks as $social) {
                if (is_array($social) && isset($social['url'])) {
                    $formattedSocialLinks[] = [
                        'icon' => $social['icon'] ?? 'link',
                        'url' => $social['url']
                    ];
                }
            }

            return [
                'footer_links' => $formattedFooterLinks,
                'contact_info' => $formattedContactInfo,
                'social_links' => $formattedSocialLinks,
                'copyright' => $this->siteData['copyright'] ?? ' ' . date('Y') . ' Tous droits réservés.'
            ];
            
        } catch (\Exception $e) {
            // En cas d'erreur, retourner des données vides plutôt que de planter
            error_log('Error in getFooterData: ' . $e->getMessage());
            return [
                'footer_links' => [],
                'contact_info' => [],
                'social_links' => [],
                'copyright' => ' ' . date('Y') . ' Tous droits réservés.'
            ];
        }
    }

    /**
     * Récupère une valeur de configuration par sa clé
     */
    public function get(string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $this->siteData;

        foreach ($keys as $k) {
            if (!is_array($value) || !array_key_exists($k, $value)) {
                return $default;
            }
            $value = $value[$k];
        }

        return $value;
    }
}
