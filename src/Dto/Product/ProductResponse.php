<?php

namespace App\Dto\Product;

/**
 *  Для запроса продуктов
 */
class ProductResponse {

    public function __construct(
        public int $id,
        public string $name,
        public string $sku,
        public float $price,
        public int $stockQuantity,
        public string $category,
        public string $createdAt,
        public string $updateAt
    )
    {
    }

    public function getId(): int {
        return $this->id;
    }
    public function getName(): string {
        return $this->name;
    }

    public function getSku(): string {
        return $this->sku;
    }

    public function getPrice(): float {
        return $this->price;
    }

    public function getStockQuantity(): int {
        return $this->stockQuantity;
    }

    public function getCategory(): int {
        return $this->category;
    }

}