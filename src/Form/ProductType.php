<?php

namespace App\Form;

use App\Entity\Product;
use App\Entity\Category;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Validator\Constraints\Image;

class ProductType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du produit'
            ])
            ->add('price', MoneyType::class, [
                'label' => 'Prix',
                'currency' => 'EUR'
            ])
            ->add('discount', IntegerType::class, [
                'label' => 'Réduction (%)',
                'required' => false,
                'attr' => [
                    'min' => 0,
                    'max' => 100
                ]
            ])
            ->add('subtitle', TextType::class, [
                'label' => 'Sous-titre',
                'required' => false
            ])
            ->add('description', TextareaType::class, [
                'label' => 'Description'
            ])
            ->add('link', UrlType::class, [
                'label' => 'Lien externe',
                'required' => false
            ])
            ->add('imageFile', FileType::class, [
                'label' => 'Image',
                'mapped' => false,
                'required' => $options['is_new'],
                'constraints' => [
                    new Image([
                        'maxSize' => '2M',
                        'mimeTypes' => ['image/jpeg', 'image/png', 'image/webp'],
                        'mimeTypesMessage' => 'Veuillez uploader une image valide (JPEG, PNG ou WebP)'
                    ])
                ]
            ])
            ->add('video', TextType::class, [
                'label' => 'Lien vidéo (optionnel)',
                'required' => false
            ])
            ->add('category', EntityType::class, [
                'class' => Category::class,
                'choice_label' => 'name',
                'label' => 'Catégorie'
            ])
            ->add('rating', IntegerType::class, [
                'label' => 'Note (0-5)',
                'required' => false,
                'attr' => [
                    'min' => 0,
                    'max' => 5
                ]
            ])
            ->add('ratingCount', IntegerType::class, [
                'label' => 'Nombre d\'avis',
                'required' => false
            ])
            ->add('stock', IntegerType::class, [
                'label' => 'Stock disponible'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Product::class,
            'is_new' => false,
        ]);
    }
}