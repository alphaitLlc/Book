<?php

namespace App\Command;

use App\Entity\Category;
use App\Repository\CategoryRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\String\Slugger\SluggerInterface;

#[AsCommand(
    name: 'app:categories:update-slugs',
    description: 'Mise à jour des slugs pour toutes les catégories existantes',
)]
class UpdateCategorySlugsCommand extends Command
{
    private EntityManagerInterface $entityManager;
    private CategoryRepository $categoryRepository;
    private SluggerInterface $slugger;

    public function __construct(
        EntityManagerInterface $entityManager,
        CategoryRepository $categoryRepository,
        SluggerInterface $slugger
    ) {
        parent::__construct();
        $this->entityManager = $entityManager;
        $this->categoryRepository = $categoryRepository;
        $this->slugger = $slugger;
    }

    protected function configure(): void
    {
        $this
            ->setHelp('Cette commande met à jour les slugs pour toutes les catégories existantes')
        ;
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $io->title('Mise à jour des slugs des catégories');

        $categories = $this->categoryRepository->findAll();
        $updated = 0;

        $io->progressStart(count($categories));

        foreach ($categories as $category) {
            $name = $category->getName();
            $slug = $this->slugger->slug($name)->lower();
            
            if ($category->getSlug() !== (string) $slug) {
                $category->setSlug((string) $slug);
                $this->entityManager->persist($category);
                $updated++;
            }
            
            $io->progressAdvance();
        }

        $this->entityManager->flush();
        $io->progressFinish();

        $io->success(sprintf('Mise à jour terminée : %d catégories mises à jour sur %d', $updated, count($categories)));

        return Command::SUCCESS;
    }
}
