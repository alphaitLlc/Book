<?php

namespace App\Controller;

use App\Entity\Product;
use App\Entity\User;
use App\Entity\Category;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class ProductController extends BaseController
{
    #[Route('/products', name: 'product_index')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $products = $entityManager->getRepository(Product::class)->findAll();
        
        return $this->renderWithFooterData('product/index.html.twig', [
            'products' => $products,
        ]);
    }

    #[Route('/product/create', name: 'create_product', methods: ['POST'])]
    public function createProduct(
        Request $request,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator
    ): Response {
        try {
            $product = $serializer->deserialize(
                $request->getContent(),
                Product::class,
                'json'
            );

            // Validation des données
            $errors = $validator->validate($product);
            if (count($errors) > 0) {
                return $this->json([
                    'status' => 'error',
                    'errors' => (string) $errors
                ], Response::HTTP_BAD_REQUEST);
            }

            // Associer l'utilisateur et la catégorie (exemple avec ID 1)
            $user = $entityManager->getRepository(User::class)->find(1);
            $category = $entityManager->getRepository(Category::class)->find(1);
            
            if (!$user || !$category) {
                return $this->json([
                    'status' => 'error',
                    'message' => 'User or Category not found'
                ], Response::HTTP_BAD_REQUEST);
            }

            $product->setUser($user);
            $product->setCategory($category);

            $entityManager->persist($product);
            $entityManager->flush();

            return $this->json([
                'status' => 'success',
                'message' => 'Product created successfully',
                'product_id' => $product->getId()
            ], Response::HTTP_CREATED);

        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Error creating product'
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/product/{id}', name: 'show_product', methods: ['GET'])]
    public function showProduct(EntityManagerInterface $entityManager, int $id): Response
    {
        $product = $entityManager->getRepository(Product::class)->find($id);
        
        if (!$product) {
            throw $this->createNotFoundException('Aucun produit trouvé avec l\'ID '.$id);
        }
        
        return $this->renderWithFooterData('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/product/{id}', name: 'app_product_edit', methods: ['PUT', 'PATCH'])]
    public function edit(
        Request $request,
        EntityManagerInterface $entityManager,
        SerializerInterface $serializer,
        ValidatorInterface $validator,
        int $id
    ): JsonResponse {
        $product = $entityManager->getRepository(Product::class)->find($id);
        
        if (!$product) {
            return $this->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], Response::HTTP_NOT_FOUND);
        }

        try {
            $serializer->deserialize(
                $request->getContent(),
                Product::class,
                'json',
                ['object_to_populate' => $product]
            );
        } catch (\Exception $e) {
            return $this->json([
                'status' => 'error',
                'message' => 'Invalid JSON data'
            ], Response::HTTP_BAD_REQUEST);
        }

        $errors = $validator->validate($product);
        if (count($errors) > 0) {
            return $this->json([
                'status' => 'error',
                'errors' => (string) $errors
            ], Response::HTTP_BAD_REQUEST);
        }

        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Product updated successfully',
            'product' => [
                'id' => $product->getId(),
                'title' => $product->getTitle(),
                'price' => $product->getPrice()
            ]
        ], Response::HTTP_OK);
    }

    #[Route('/product/{id}', name: 'remove_product', methods: ['DELETE'])]
    public function remove(EntityManagerInterface $entityManager, int $id): JsonResponse
    {
        $product = $entityManager->getRepository(Product::class)->find($id);
        
        if (!$product) {
            return $this->json([
                'status' => 'error',
                'message' => 'Product not found'
            ], Response::HTTP_NOT_FOUND);
        }

        $entityManager->remove($product);
        $entityManager->flush();

        return $this->json([
            'status' => 'success',
            'message' => 'Product deleted successfully'
        ], Response::HTTP_OK);
    }
}