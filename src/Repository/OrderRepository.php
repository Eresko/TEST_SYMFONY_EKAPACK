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


    public function getOrderByFilter(IndexOrderDto $dto): array
    {
        $query = $this->createQueryBuilder('orders')
            ->select('orders', 'customer', 'items', 'product')
            ->leftJoin('orders.customer', 'customer')
            ->leftJoin('orders.items', 'items')
            ->leftJoin('items.product', 'product');

        if ($dto->getStatus()) {
            $query->andWhere('orders.status = :status')
                ->setParameter('status', $dto->getStatus());
        }

        if ($dto->getCustomerId()) {
            $customer = $this->getEntityManager()->getReference(Customer::class, $dto->getCustomerId());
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

        return $query->orderBy('orders.id', 'ASC')
            ->getQuery()
            ->getResult();
    }


    /**
     * @param int $id
     * @return Order|null
     */
    public function getOrderById(int $id): ?Order {
        return $this->createQueryBuilder('orders')
            ->where('orders.id = :id')
            ->setParameter('id', $id)
            ->select('orders', 'customer', 'items', 'product')
            ->leftJoin('orders.customer', 'customer')
            ->leftJoin('orders.items', 'items')
            ->leftJoin('items.product', 'product')
            ->getQuery()
            ->getOneOrNullResult();


    }

    /**
     * @param Order $order
     * @return bool
     */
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