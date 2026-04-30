<?php

namespace App\Entity;

use App\Repository\OrderRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Carbon\Carbon;
use Gedmo\Mapping\Annotation as Gedmo;
use App\Enums\StatusOrderEnum;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\Table(name: 'orders')]
class Order
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Customer::class)]
    #[ORM\JoinColumn(name: "customer_id", referencedColumnName: "id", nullable: true)]
    private ?Customer $customer = null;

    #[ORM\Column(type: 'string', enumType: StatusOrderEnum::class)]
    private StatusOrderEnum $status;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2, options: ['comment' => 'Итоговая сумма'])]
    private string $total_amount = "0.00";

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => 'Дата подтверждения'])]
    private ?\DateTime $confirmed_at = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true, options: ['comment' => 'Дата отправки'])]
    private ?\DateTime $shipped_at = null;

    #[Gedmo\Timestampable(on: 'create')]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $created_at = null;

    #[Gedmo\Timestampable(on: 'update')]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $updated_at = null;

    #[ORM\OneToMany(mappedBy: "order", targetEntity: OrderItem::class, cascade: ["persist"])]
    private Collection $items;

    public function __construct()
    {
        $this->status = StatusOrderEnum::NEW;
        $this->items = new ArrayCollection();
    }
    
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCustomer(): ?Customer
    {
        return $this->customer;
    }

    public function setCustomer(?Customer $customer): self
    {
        $this->customer = $customer;
        return $this;
    }

    public function getStatus(): StatusOrderEnum
    {
        return $this->status;
    }

    public function setStatus(StatusOrderEnum $status): self
    {
        $this->status = $status;
        return $this;
    }

    public function getTotalAmount(): string
    {
        return $this->total_amount;
    }

    public function setTotalAmount(string $total_amount): self
    {
        $this->total_amount = $total_amount;
        return $this;
    }

    public function getConfirmedAt(): ?\DateTime
    {
        return $this->confirmed_at;
    }

    public function setConfirmedAt(?\DateTime $confirmed_at): self
    {
        $this->confirmed_at = $confirmed_at;
        return $this;
    }

    public function getShippedAt(): ?\DateTime
    {
        return $this->shipped_at;
    }

    public function setShippedAt(?\DateTime $shipped_at): self
    {
        $this->shipped_at = $shipped_at;
        return $this;
    }


    public function getItems(): Collection
    {
        return $this->items;
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }

    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {
        $this->created_at = new \DateTime();
        $this->updated_at = new \DateTime();
    }

    #[ORM\PreUpdate]
    public function setUpdateAtValue(): void
    {
        $this->updated_at = new \DateTime();
    }


    public function addItem(Product $product, int $quantity): void
    {
        $item = new OrderItem();
        $item->setOrder($this);
        $item->setProduct($product);
        $item->setQuantity($quantity);
        $item->setUnitPrice($product->getPrice());
        $totalPrice = $quantity * $product->getPrice();
        $item->setTotalPrice($totalPrice);
        $this->items->add($item);
        $itemTotal = $product->getPrice() * $quantity;
        $this->total_amount = (string)((float)$this->total_amount + $itemTotal);
    }
}