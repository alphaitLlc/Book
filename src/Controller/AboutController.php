<?php

namespace App\Controller;

use App\Entity\About;
use App\Repository\AboutRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\String\Slugger\SluggerInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\File\Exception\FileException;

class AboutController extends AbstractController
{
    #[Route('/a-propos', name: 'app_about')]
    public function index(AboutRepository $aboutRepository): Response
    {
        $about = $aboutRepository->findOrCreateAboutPage();
        
        if (!$about) {
            $this->addFlash('warning', 'La page "À propos" n\'existe pas encore.');
            return $this->redirectToRoute('app_about_edit');
        }

        return $this->render('about/index.html.twig', [
            'about' => $about,
        ]);
    }

    #[Route('/admin/a-propos/edit', name: 'app_about_edit')]
    public function edit(
        Request $request,
        AboutRepository $aboutRepository,
        EntityManagerInterface $entityManager,
        SluggerInterface $slugger
    ): Response {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $about = $aboutRepository->findAboutPage() ?? new About();

        $form = $this->createFormBuilder($about)
            ->add('title', TextType::class, [
                'label' => 'Titre',
                'attr' => ['class' => 'form-control mb-3'],
                'constraints' => [
                    new NotBlank(['message' => 'Le titre est requis']),
                    new Length([
                        'max' => 255,
                        'maxMessage' => 'Le titre ne doit pas dépasser {{ limit }} caractères'
                    ])
                ]
            ])
            ->add('slug', TextType::class, [
                'label' => 'Slug (URL)',
                'required' => false,
                'attr' => [
                    'class' => 'form-control mb-3',
                    'placeholder' => 'Laisser vide pour générer automatiquement'
                ],
                'constraints' => [
                    new Length(['max' => 255]),
                    new Regex([
                        'pattern' => '/^[a-z0-9\-]+$/',
                        'message' => 'Seuls les caractères alphanumériques et tirets sont autorisés'
                    ])
                ]
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description',
                'attr' => [
                    'class' => 'form-control mb-3',
                    'rows' => 8
                ],
                'constraints' => [
                    new NotBlank(['message' => 'La description est requise'])
                ]
            ])
            ->add('image', FileType::class, [
                'label' => 'Image',
                'mapped' => false,
                'required' => !$about->getImage(),
                'attr' => ['class' => 'form-control mb-3'],
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'mimeTypesMessage' => 'Veuillez uploader une image valide (JPEG, PNG ou WebP)'
                    ])
                ]
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            /** @var UploadedFile $imageFile */
            $imageFile = $form->get('image')->getData();
            
            if ($imageFile) {
                $originalFilename = pathinfo($imageFile->getClientOriginalName(), PATHINFO_FILENAME);
                $safeFilename = $slugger->slug($originalFilename);
                $newFilename = $safeFilename.'-'.uniqid().'.'.$imageFile->guessExtension();

                try {
                    $imageFile->move(
                        $this->getParameter('about_images_directory'),
                        $newFilename
                    );
                    // Supprime l'ancienne image si elle existe
                    if ($about->getImage()) {
                        $oldImagePath = $this->getParameter('about_images_directory').'/'.$about->getImage();
                        if (file_exists($oldImagePath)) {
                            unlink($oldImagePath);
                        }
                    }
                    $about->setImage($newFilename);
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de l\'image');
                }
            }

            if (empty($about->getSlug())) {
                $about->setSlug($slugger->slug($about->getTitle())->lower());
            }

            $entityManager->persist($about);
            $entityManager->flush();

            $this->addFlash('success', 'La page a été mise à jour avec succès !');
            return $this->redirectToRoute('app_about');
        }

        return $this->render('about/edit.html.twig', [
            'form' => $form->createView(),
            'about' => $about,
            'currentImage' => $about->getImage()
        ]);
    }
}