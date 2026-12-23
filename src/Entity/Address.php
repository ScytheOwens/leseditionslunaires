<?php

namespace App\Entity;

use App\Entity\Trait\CoreTrait;
use App\Repository\AddressRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AddressRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Address
{
    use CoreTrait;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $firstName = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $lastName = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $email = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $phoneNumber = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $street = null;

    #[ORM\Column(nullable: true)]
    #[Assert\NotBlank]
    private ?string $complement = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $postalCode = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $city = null;

    #[ORM\Column]
    #[Assert\NotBlank]
    private ?string $country = null;

    #[ORM\OneToOne(mappedBy: 'billingAddress', targetEntity: Order::class)]
    private ?Order $billedOrder = null;

    #[ORM\OneToOne(mappedBy: 'shippingAddress', targetEntity: Order::class)]
    private ?Order $shippedOrder = null;

    public function __construct()
    {
        $this->initializeCoreProperties();

        $this->addresses = new ArrayCollection();
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;

        return $this;
    }

    public function getPhoneNumber(): ?string
    {
        return $this->phoneNumber;
    }

    public function setPhoneNumber(string $phoneNumber): self
    {
        $this->phoneNumber = $phoneNumber;

        return $this;
    }

    public function getStreet(): ?string
    {
        return $this->street;
    }

    public function setStreet(string $street): self
    {
        $this->street = $street;

        return $this;
    }

    public function getComplement(): ?string
    {
        return $this->complement;
    }

    public function setComplement(?string $complement): self
    {
        $this->complement = $complement;

        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(string $postalCode): self
    {
        $this->postalCode = $postalCode;

        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(string $city): self
    {
        $this->city = $city;

        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(string $country): self
    {
        $this->country = $country;

        return $this;
    }

    public function getBilledOrder(): ?Order
    {
        return $this->billedOrder;
    }

    public function setBilledOrder(Order $billedOrder): self
    {
        $this->billedOrder = $billedOrder;
        $billedOrder->setBillingAddress($this);

        return $this;
    }

    public function getShippedOrder(): ?Order
    {
        return $this->shippedOrder;
    }

    public function setShippedOrder(?Order $shippedOrder): self
    {
        $this->shippedOrder = $shippedOrder;
        $shippedOrder?->setShippedOrder($this);

        return $this;
    }
}
