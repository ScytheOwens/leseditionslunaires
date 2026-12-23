<?php

namespace App\Manager;

use App\Entity\Cart;
use App\Entity\CartItem;
use App\Entity\ProductVariant;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RequestStack;

class CartManager
{
    public const MAX_DELIVERY_FEES = '300';
    public const PAPERBACK_NAME = 'Broché';

    private const SESSION_CART_KEY = 'cart_id';

    private ?Cart $cart = null;

    public function __construct(
        private RequestStack $request,
        private EntityManagerInterface $em,
    ) {
    }

    public function getSessionCart(bool $idOnly = false): string|Cart
    {
        if (!empty($this->cart) && !$idOnly) {
            return $this->cart;
        }

        $session = $this->request->getSession();

        $cartId = $session->get(self::SESSION_CART_KEY);
        $cart = null;

        if (empty($cartId)) {
            $cart = (new Cart())->setSessionToken($session->getId());

            $this->em->persist($cart);
            $this->em->flush();

            $this->cart = $cart;
            $cartId = $cart->getId();
            $session->set(self::SESSION_CART_KEY, $cartId);
        }

        if ($idOnly) {
            return $cartId;
        }

        if (empty($cart)) {
            $cart = $this->em->getRepository(Cart::class)->find($cartId);
        }

        $this->cart = $cart;

        return $cart;
    }

    public function createOrUpdateCartItem(ProductVariant $productVariant, int $quantity): void
    {
        $cart = $this->getSessionCart();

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

        if (1 > $quantity) {
            $this->cart->removeCartItem($cartItem);
            $this->em->flush();

            $this->cart = $cart;

            return;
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

        $this->cart = $cart;
    }

    public function getProductVariants(): array
    {
        $productReferences = [];
        foreach ($this->getSessionCart()->getCartItems() as $item) {
            $productReferences[] = $item->getReference();
        }

        return $this->em->getRepository(ProductVariant::class)->findBy(['reference' => $productReferences], ['name' => 'ASC']);
    }

    public function getProductMediaByReference(): array
    {
        $mediaByReference = [];
        foreach ($this->getProductVariants() as $variant) {
            if (!$variant->getMedia()->isEmpty()) {
                $mediaByReference[$variant->getReference()] = $variant->getMedia();

                continue;
            }

            $mediaByReference[$variant->getReference()] = $variant->getProduct()->getMainVariant()->getMedia();
        }

        return $mediaByReference;
    }

    public function hasPhysicalItem(): bool
    {
        foreach ($this->getProductVariants() as $variant) {
            if (self::PAPERBACK_NAME === $variant->getName()) {
                return true;
            }
        }

        return false;
    }
}
