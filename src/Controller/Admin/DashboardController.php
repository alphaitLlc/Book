<?php

namespace App\Controller\Admin;

use App\Entity\Product;
use App\Entity\User;
use App\Entity\Category;
use App\Entity\Blog;
use App\Entity\About;
use App\Entity\Contact;
use App\Entity\Feature;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        
        // Redirige vers le CRUD Product par défaut
        return $this->redirect($adminUrlGenerator->setController(ProductCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Books Admin');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('ADMIN', 'fa fa-cog');
        yield MenuItem::linkToCrud('Users', 'fa fa-users', User::class);
        yield MenuItem::linkToCrud('Products', 'fa fa-box', Product::class);
        yield MenuItem::linkToCrud('Categories', 'fa fa-tags', Category::class);
        yield MenuItem::linkToCrud('Blog', 'fa fa-blog', Blog::class);
        yield MenuItem::linkToCrud('About', 'fa fa-info-circle', About::class);
        yield MenuItem::linkToCrud('Contact', 'fa fa-envelope', Contact::class);
        yield MenuItem::linkToCrud('Features', 'fa fa-star', Feature::class);
    }
}
