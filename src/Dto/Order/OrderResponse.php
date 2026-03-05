<?php

namespace App\Dto\Order;

use App\Enums\StatusOrderEnum;
/**
 *  Для ответа заказов
 */
class OrderResponse {

    public function __construct(
        public int $id,
        public StatusOrderEnum $status,
        public  $customer,
        public float $totalPriceAmount,
        public ?string $shippedAt,
        public ?string $confirmedAt,
        public ?array $items,
    )
    {
    }
}