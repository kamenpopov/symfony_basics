<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class ProductController extends AbstractController
{
    #[Route('/product', name: 'create_product')]
    public function createProduct(EntityManagerInterface $entityManager, ValidatorInterface $validator): Response {
        $product = new Product();
        $product->setName("Keyboard");
        $product->setPrice(1999);
        $product->setDescription("Something something");

        $errors = $validator->validate($product);

        if(count($errors) > 0) {
            return new Response((string) $errors, Response::HTTP_BAD_REQUEST);
        }

        $entityManager->persist($product);
        $entityManager->flush();

        return new Response("Created product with id: " . $product->getId());
    }

    #[Route('/product/{id}', name: 'product_show')]
    public function show(ProductRepository $productRepository, int $id): Response {
        $product = $productRepository->find($id);

        if(!$product) {
            throw $this->createNotFoundException('Product not found with id '.$id);
        }

        return new Response($product->getName());
    }

    #[Route('/product/edit/{id}', name: 'product_edit')]
    public function editProduct(EntityManagerInterface $entityManager, int $id): Response {
        $product = $entityManager->getRepository(Product::class)->find($id);

        if(!$product) {
            throw $this->createNotFoundException('Product not found with id '.$id);
        }

        $product->setName($product->getName() . " - Edited");
        $entityManager->flush();

        return $this->redirectToRoute('product_show', ['id' => $product->getId()]);
    }
}
