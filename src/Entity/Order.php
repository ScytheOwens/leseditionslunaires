<?php

namespace App\Entity;

use App\Entity\Address;
use App\Entity\Cart;
use App\Entity\Trait\CoreTrait;
use App\Repository\OrderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: 'purchase_order')]
#[ORM\HasLifecycleCallbacks]
class Order
{
    use CoreTrait;

    #[ORM\Column(unique: true)]
    #[Assert\NotBlank]
    private ?string $reference = null;

    #[ORM\OneToOne(inversedBy: 'order', targetEntity: Cart::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Cart $cart = null;

    #[ORM\OneToOne(inversedBy: 'billedOrder', targetEntity: Address::class, cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: false)]
    private ?Address $billingAddress = null;

    #[ORM\OneToOne(inversedBy: 'shippedOrder', targetEntity: Address::class, cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: true)]
    private ?Address $shippingAddress = null;

    public function __construct()
    {
        $this->initializeCoreProperties();
    }

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): self
    {
        $this->reference = $reference;

        return $this;
    }

    public function getCart(): ?Cart
    {
        return $this->order;
    }

    public function setCart(?Cart $cart): self
    {
        $this->cart = $cart;

        return $this;
    }

    public function getBillingAddress(): ?Address
    {
        return $this->billingAddress;
    }

    public function setBillingAddress(Address $billingAddress): self
    {
        $this->billingAddress = $billingAddress;

        return $this;
    }

    public function getShippingAddress(): ?Address
    {
        return $this->shippingAddress;
    }

    public function setShippingAddress(?Address $shippingAddress): self
    {
        $this->shippingAddress = $shippingAddress;

        return $this;
    }
}
