<?php

namespace App\Entity;

use App\Repository\ProductRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Carbon\Carbon;
use phpDocumentor\Reflection\Types\Boolean;
use Gedmo\Mapping\Annotation as Gedmo;



#[Behavior\CreatedAt(
    field: 'createdAt',   // Required. By default 'createdAt'
    column: 'created_at'  // Optional. By default 'null'. If not set, will be used information from property declaration.
)]
#[Behavior\UpdatedAt(
    field: 'updatedAt',   // Required. By default 'updatedAt'
    column: 'updated_at'  // Optional. By default 'null'. If not set, will be used information from property declaration.
)]

#[ORM\Entity(repositoryClass: ProductRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\Table(name: 'product')]
#[ORM\Index(name: 'idx_category', columns: ['category'])]
class Product
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column(length: 255, options: ['comment' => 'Код товара, уникальный'], unique: true)]
    private string $sku;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2,options: ['comment' => 'Цена'])]
    private string $price;

    #[ORM\Column(type: Types::INTEGER,options: ['comment' => 'Цена'])]
    private int $stock_quantity;

    #[ORM\Column(length: 255, options: ['comment' => 'Категория'])]
    private string $category;

    #[Gedmo\Timestampable(on: 'create')]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $created_at = null;

    #[Gedmo\Timestampable(on: 'update')]
    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $updated_at = null;


    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function setSku(string $sku): static
    {
        $this->sku = $sku;

        return $this;
    }

    public function getPrice(): ?string
    {
        return $this->price;
    }

    public function setPrice(?string $price): static
    {
        $this->price = $price;

        return $this;
    }

    public function getStockQuantity(): int
    {
        return $this->stock_quantity;
    }

    public function setStockQuantity(int $stockQuantity): static
    {
        $this->stock_quantity = $stockQuantity;

        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): static
    {
        $this->category = $category;

        return $this;
    }
    
    #[ORM\PrePersist]
    public function setCreatedAtValue(): void
    {

        $this->created_at =  new \DateTime();
        $this->updated_at =  new \DateTime();
    }

    #[ORM\PrePersist]
    public function setUpdateAtValue(): void
    {

        $this->updated_at =  new \DateTime();
    }

    public function getCreatedAt(): ?\DateTime
    {
        return $this->created_at;
    }
    public function getUpdatedAt(): ?\DateTime
    {
        return $this->updated_at;
    }

}