<?php

namespace App\Controller;

use App\Entity\ProductVariant;
use App\Manager\CartManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/panier', name: 'cart_')]
class CartController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $em,
        private CartManager $cartManager
    ) {
    }

    #[Route('/', name: 'show')]
    public function show(): Response
    {
        return $this->render('cart/show.html.twig', [
            'cart' => $this->cartManager->getSessionCart(),
            'delivery_fees' => $this->cartManager->hasPhysicalItem() ? CartManager::MAX_DELIVERY_FEES : 0,
            'media_by_reference' => $this->cartManager->getProductMediaByReference(),
        ]);
    }

    #[Route('produit/{reference}/{quantity}', name: 'product_update')]
    public function updateProduct(string $reference, int $quantity): Response
    {
        $productVariant = $this->em->getRepository(ProductVariant::class)->findOneBy(['reference' => $reference]);

        if (empty($productVariant)) {
            $this->addFlash('error', sprintf('Le produit %s n\'existe pas.', $reference));

            return $this->redirectToRoute('app_product_list');
        }

        $this->cartManager->createOrUpdateCartItem($productVariant, $quantity);

        $this->addFlash('success', sprintf('"%s - %s" a été ajouté à votre panier.', $productVariant->getProduct()->getName() ,$productVariant->getName()));

        return $this->redirectToRoute('app_cart_show');
    }
}
