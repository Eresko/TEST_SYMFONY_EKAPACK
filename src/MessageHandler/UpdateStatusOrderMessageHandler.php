<?php
namespace App\MessageHandler;

use App\Message\UpdateStatusOrderMessage;
use App\Repository\OrderRepository;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;
use \App\Enums\StatusOrderEnum;
#[AsMessageHandler]
class UpdateStatusOrderMessageHandler
{
    public function __construct(
        private OrderRepository $orderRepository,
    ) {}

    public function __invoke(UpdateStatusOrderMessage $message)
    {

        $orderId = $message->getOrderId();
        $status = $message->getStatus();
        $order = $this->orderRepository->getOrderById($orderId);

        if ($order) {
            $statusEnum = StatusOrderEnum::from($status);
            $order->setStatus($statusEnum);
            $this->orderRepository->update($order);
        }
    }
}