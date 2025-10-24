<?php

namespace App\DataFixtures;

use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\String\Slugger\SluggerInterface;

class CategoryFixtures extends Fixture
{
    private SluggerInterface $slugger;

    public function __construct(SluggerInterface $slugger)
    {
        $this->slugger = $slugger;
    }

    public function load(ObjectManager $manager): void
    {
        $categories = [
            'Développement Web' => ['développement', 'web', 'programmation'],
            'Design Graphique' => ['design', 'graphisme', 'création'],
            'Marketing Digital' => ['marketing', 'réseaux sociaux', 'publicité'],
            'Photographie' => ['photo', 'image', 'retouche'],
            'Business' => ['entreprise', 'gestion', 'management'],
            'Informatique' => ['informatique', 'technologie', 'ordinateurs'],
            'Langues' => ['langue', 'apprentissage', 'traduction'],
            'Musique' => ['musique', 'instruments', 'composition'],
            'Santé' => ['santé', 'bien-être', 'médecine'],
            'Cuisine' => ['cuisine', 'recettes', 'gastronomie'],
            'Écriture' => ['écriture', 'rédaction', 'littérature'],
            'Mode' => ['mode', 'stylisme', 'vêtements'],
            'Vidéo' => ['vidéo', 'montage', 'production'],
            'Finance' => ['finance', 'investissement', 'comptabilité'],
            'Développement Personnel' => ['développement personnel', 'coaching', 'motivation'],
            'Sciences' => ['science', 'recherche', 'découverte'],
            'Art' => ['art', 'création', 'expression'],
            'Sport' => ['sport', 'exercice', 'entraînement'],
            'Voyages' => ['voyage', 'tourisme', 'découverte'],
            'Jeux' => ['jeu', 'divertissement', 'loisirs']
        ];

        foreach ($categories as $name => $tags) {
            $category = new Category();
            $category->setName($name);
            $category->setTag($tags);
            
            // Générer le slug à partir du nom
            $slug = $this->slugger->slug($name)->lower();
            $category->setSlug($slug);
            
            $manager->persist($category);
            
            // Référence pour utilisation dans d'autres fixtures
            $this->addReference('category_' . strtolower(str_replace(' ', '_', $name)), $category);
        }

        $manager->flush();
    }
}
