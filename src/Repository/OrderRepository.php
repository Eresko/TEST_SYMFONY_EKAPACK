<?php

namespace App\Repository;

use App\Dto\Order\IndexOrderDto;
use App\Entity\Order;
use App\Entity\Customer;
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
use Doctrine\Common\Collections\ArrayCollection;
/**
 * @extends ServiceEntityRepository<Athlete>
 */
class OrderRepository extends ServiceEntityRepository
{

    private FinderInterface $finder;
    private Client $elasticaClient;
    protected EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Order::class);
        $this->entityManager = $entityManager;
    }


    public function get():array
    {
        return $this->createQueryBuilder('order')
            ->orderBy('order.id', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @param int $customerId
     * @param float $totalAmount
     * @return Order
     */
    public function createOrder(int $customerId,float $totalAmount):Order {
        $customer = $this->entityManager->getReference(Customer::class, $customerId);
        $orderModel = new Order();
        $orderModel->setCustomer($customer);
        $orderModel->setTotalAmount($totalAmount);
        $this->entityManager->persist($orderModel);
        $this->entityManager->flush();
        return $orderModel;
    }

    public function getOrderByFilter(IndexOrderDto $dto): ArrayCollection
    {
        $query = $this->createQueryBuilder('orders');

        if ($dto->getStatus()) {
            $query->andWhere('orders.status = :status')
                ->setParameter('status', $dto->getStatus());
        }

        if ($dto->getCustomerId()) {
            $customer = $this->entityManager->getReference(Order::class, $dto->getCustomerId());
            $query->andWhere('orders.customer = :customer')
                ->setParameter('customer', $customer);
        }

        if ($dto->getDateFrom()) {
            $query->andWhere('orders.created_at >= :dateFrom')
                ->setParameter('dateFrom', $dto->getDateFrom());
        }

        if ($dto->getDateTo()) {
            $query->andWhere('orders.created_at <= :dateTo')
                ->setParameter('dateTo', $dto->getDateTo());
        }

        $orders = $query->orderBy('orders.id', 'ASC')
            ->getQuery()
            ->getResult();

        return new ArrayCollection($orders);
    }
    
    public function getOrderById(int $id): ?Order {
        return $this->createQueryBuilder('orders')
            ->where('orders.id = :id')
            ->setParameter('id', $id)
            ->orderBy('orders.id', 'ASC')
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function update(Order $order): bool
    {
        $this->entityManager->persist($order);
        try {
            $this->entityManager->flush();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

}