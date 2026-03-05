<?php
namespace App\Services\OrderServices;

use App\Entity\Order;
use App\Enums\AllowTransactionEnum;
use Illuminate\Support\Facades\DB;
use App\Repository\OrderRepository;
use App\Repository\ProductRepository;
use App\Repository\OrderItemRepository;
use App\Dto\Order\IndexOrderDto;
use Illuminate\Support\Collection;
use App\Dto\Order\CreateOrderDto;
use App\Dto\Order\OrderResponse;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\LockMode;
use Doctrine\Common\Collections\ArrayCollection;
use Exception;
use Symfony\Component\Messenger\MessageBusInterface;
use App\Message\UpdateStatusOrderMessage;
class OrderService
{
    public function __construct(
        private OrderRepository $orderRepository,
        private ProductRepository $productRepository,
        private EntityManagerInterface $entityManager,
        private OrderItemRepository $orderItemRepository,
        private MessageBusInterface $messageBusInterface,

    ) {}

    public function createOrder(CreateOrderDto $dto): array
    {

        return $this->entityManager->getConnection()->transactional(function () use ($dto) {
            $totalAmount = 0;
            $products = [];
            foreach ($dto->getItems() as $item) {
                $product = $this->productRepository->getProductById($item['product_id']);

                if (!$product) {
                    throw new \Exception("Продукт не найден");
                }

                if ($product->getStockQuantity() < $item['quantity']) {
                    throw new \Exception("Недостаточно товаров для продукта {$product->getName()}");
                }

                $products[$item['product_id']] = $product;
                $totalAmount += $item['quantity'] * $product->getPrice();
            }
            $order = $this->orderRepository->createOrder(
                $dto->getCustomerId(),
                $totalAmount
            );
            foreach ($dto->getItems() as $item) {
                $product = $products[$item['product_id']];

                $this->orderItemRepository->createOrderItem(
                    $order->getId(),
                    $item['product_id'],
                    $item['quantity'],
                    $product->getPrice(),
                    $item['quantity'] * $product->getPrice()
                );

                $this->productRepository->decreaseStock(
                    $item['product_id'],
                    $item['quantity']
                );
            }

            return [
                'order_id' => $order->getId(),
                'status' => 'успешно создан'
            ];
        });
    }


    /**
     * @param IndexOrderDto $dto
     * @return Collection
     */
    public function getOrders(IndexOrderDto $dto):array {
        return $this->orderRepository->getOrderByFilter($dto)->map(function ($order)  {
            $items = $order->getItems()->map(function ($item) {
                return [
                    'productName' => $item->getProduct()->getName(),
                    'quantity' => $item->getQuantity(),
                    'unitPrice' => $item->getUnitPrice(),
                    'totalPrice' => $item->getQuantity() * $item->getUnitPrice(),
                ];
            })->getValues();
            return new OrderResponse(
                $order->getId(),
                $order->getStatus(),
                $order->getCustomer()->getName(),
                $order->getTotalAmount(),
                $order->getShippedAt(),
                $order->getConfirmedAt(),
                $items
            );
        })->getValues();
    }

    /**
     * @param int $id
     * @return Order|null
     */
    public function getOrderById(int $id):?OrderResponse {
        $order = $this->orderRepository->getOrderById($id);
        if (!$order) {
            return null;
        }
        $items = $order->getItems()->map(function ($item) {
            return [
                'productName' => $item->getProduct()->getName(),
                'quantity' => $item->getQuantity(),
                'unitPrice' => $item->getUnitPrice(),
                'totalPrice' => $item->getQuantity() * $item->getUnitPrice(),
            ];
        })->getValues();
        return new OrderResponse(
            $order->getId(),
            $order->getStatus(),
            $order->getCustomer()->getName(),
            $order->getTotalAmount(),
            $order->getShippedAt(),
            $order->getConfirmedAt(),
            $items
        );
    }

    /**
     * @param int $id
     * @param string $status
     * @return bool
     * @throws Exception
     */
    public function updateStatusById(int $id, string $status): bool
    {
        $order = $this->orderRepository->getOrderById($id);
        if (!$order) {
            return false;
        }

        $currentStatus = $order->getStatus();

        try {
            $currentStatusEnum = AllowTransactionEnum::from($currentStatus->value);
            $newStatusEnum = AllowTransactionEnum::from($status);
        } catch (\ValueError $e) {
            throw new \Exception('Недопустимый статус: ' . $status);
        }

        $transitions = AllowTransactionEnum::getTransitions();

        $currentKey = $currentStatusEnum->value;
        $newKey = $newStatusEnum->value;


        if (!isset($transitions[$currentKey]) || !in_array($newKey, $transitions[$currentKey])) {
            throw new \Exception('Недопустимый переход из ' . $currentStatus . ' в ' . $status);
        }

        if ($newStatusEnum === AllowTransactionEnum::CONFIRMED) {
            $this->messageBusInterface->dispatch(new UpdateStatusOrderMessage($order->getId(), $status));
            return true;
        }


         $order->setStatus($newStatusEnum->value);
        return $this->orderRepository->update($order);
    }
    
}