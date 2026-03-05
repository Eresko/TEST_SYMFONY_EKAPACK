<?php

namespace App\Repository;

use App\Entity\OrderItem;
use App\Entity\Order;
use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use Carbon\Carbon;
use FOS\ElasticaBundle\Finder\FinderInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Elastica\Query;
use Elastica\Query\QueryString;
use Elastica\Query\BoolQuery;
use Elastica\Query\Term;
use Elastica\Document;
use Elastica\Client;
/**
 * @extends ServiceEntityRepository<Athlete>
 */
class OrderItemRepository extends ServiceEntityRepository
{

    private FinderInterface $finder;
    private Client $elasticaClient;
    protected EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, OrderItem::class);
        $this->entityManager = $entityManager;
    }


    public function get():array
    {
        return $this->createQueryBuilder('order_item')
            ->orderBy('order_item.id', 'ASC')
            ->getQuery()
            ->getResult();
    }


    public function createOrderItem(int $orderId, int $productId, int $quantity,float $unitPrice,float $totalPrice): OrderItem
    {
        $order = $this->entityManager->getReference(Order::class, $orderId);
        $product = $this->entityManager->getReference(Product::class, $productId);
        $orderItemModel = new OrderItem();
        $orderItemModel->setOrder($order);
        $orderItemModel->setProduct($product);
        $orderItemModel->setQuantity($quantity);
        $orderItemModel->setUnitPrice((string)$unitPrice);
        $orderItemModel->setTotalPrice((string)$totalPrice);
        $this->entityManager->persist($orderItemModel);
        $this->entityManager->flush();

        return $orderItemModel;


    }

}