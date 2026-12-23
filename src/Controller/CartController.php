<?php

namespace App\Controller;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\ProductVariant;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/panier', name: 'cart_')]
class CartController extends AbstractController
{
    private const SESSION_CART_KEY = 'cart_id';
    private const MAX_DELIVERY_FEES = '300';
    private const PAPERBACK_NAME = 'Broché';

    public function __construct(private EntityManagerInterface $em)
    {
    }

    #[Route('/', name: 'show')]
    public function show(Request $request): Response
    {
        $cart = $this->getSessionCart($request, false);

        $productReferences = [];
        foreach ($cart->getCartItems() as $item) {
            $productReferences[] = $item->getReference();
        }

        $productVariants = $this->em->getRepository(ProductVariant::class)->findBy(['reference' => $productReferences], ['name' => 'ASC']);

        $mediaByReference = [];
        $isNumericOrder = true;
        foreach ($productVariants as $variant) {
            if (self::PAPERBACK_NAME === $variant->getName()) {
                $isNumericOrder = false;
            }

            if (!empty($variant->getMedia())) {
                $mediaByReference[$variant->getReference()] = $variant->getMedia();

                continue;
            }

            $mediaByReference[$variant->getReference()] = $variant->getProduct()->getMainVariant()->getMedia();
        }

        return $this->render('cart/show.html.twig', [
            'cart' => $cart,
            'delivery_fees' => $isNumericOrder ? 0 : self::MAX_DELIVERY_FEES,
            'media_by_reference' => $mediaByReference,
        ]);
    }

    #[Route('produit/{reference}/{quantity}', name: 'product_update')]
    public function updateProduct(Request $request, string $reference, int $quantity): Response
    {
        $productVariant = $this->em->getRepository(ProductVariant::class)->findOneBy(['reference' => $reference]);

        if (empty($productVariant)) {
            $this->addFlash('error', sprintf('Le produit %s n\'existe pas.', $reference));

            return $this->redirectToRoute('app_product_list');
        }

        $this->createOrUpdateCartItem($productVariant, $quantity, $request);
        $this->addFlash('success', sprintf('"%s - %s" a été ajouté à votre panier.', $productVariant->getProduct()->getName() ,$productVariant->getName()));

        return $this->redirectToRoute('app_cart_show');
    }

    private function createOrUpdateCartItem(ProductVariant $productVariant, int $quantity, Request $request): void
    {
        $cart = $this->getSessionCart($request, false);

        $cartItem = null;
        foreach ($cart->getCartItems() as $item) {
            if ($item->getReference() === $productVariant->getReference()) {
                $cartItem = $item;

                break;
            }
        }

        if (empty($cartItem)) {
            $cartItem = new CartItem();
        }

        $cartItem
            ->setName(sprintf('%s - %s', $productVariant->getProduct()->getName(), $productVariant->getName()))
            ->setReference($productVariant->getReference())
            ->setQuantity($quantity)
            ->setRawPrice($productVariant->getRawPrice())
            ->setTaxRate($productVariant->getTaxRate())
            ->setWeight($productVariant->getWeight())
            ->setCart($cart)
        ;

        $this->em->persist($cartItem);
        $this->em->flush();
    }

    private function getSessionCart(Request $request, bool $idOnly = true): string|Cart
    {
        $cartId = $request->getSession()->get(self::SESSION_CART_KEY);
        $cart = null;

        if (empty($cartId)) {
            $cart = (new Cart())->setSessionToken($request->getSession()->getId());

            $this->em->persist($cart);
            $this->em->flush();

            $cartId = $cart->getId();
            $request->getSession()->set(self::SESSION_CART_KEY, $cartId);
        }

        if ($idOnly) {
            return $cartId;
        }

        if (empty($cart)) {
            $cart = $this->em->getRepository(Cart::class)->find($cartId);
        }

        return $cart;
    }
}
