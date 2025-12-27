<?php
declare(strict_types=1);

namespace App\Controller;

use App\Form\Type\ProductPurchaseType;
use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class ProductController extends AbstractController
{
    public function __construct(
        private readonly CartService $cartService
    ) {}

    #[Route(path: '/product/{id}', name: 'app_product_show', methods: ['GET', 'POST'])]
    public function show(Request $request, ?int $id = null): Response
    {
        $form = $this->createForm(ProductPurchaseType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $purchaseData = $form->getData();
            
            try {
                $this->cartService->addProduct($purchaseData);
                $this->addFlash('success', 'Product successfully added to cart.');
                
                return $this->redirectToRoute('app_cart_index');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Failed to add product to cart.');
            }
        }

        return $this->render('product/show.html.twig', [
            'form' => $form,
        ]);
    }
}