<?php

namespace App\Repository;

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
/**
 * @extends ServiceEntityRepository<Athlete>
 */
class CustomerRepository extends ServiceEntityRepository
{

    private FinderInterface $finder;
    private Client $elasticaClient;
    protected EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        $this->entityManager = $entityManager;
    }


    public function get():array
    {
        return $this->createQueryBuilder('customer')
            ->orderBy('customer.name', 'ASC')
            ->getQuery()
            ->getResult();
    }


    public function getCustomerById(int $id):?Customer
    {
        return $this->createQueryBuilder('customer')
            ->where('customer.id = :id')
            ->setParameter('id', $id)
            ->orderBy('customer.name', 'ASC')
            ->getQuery()
            ->getOneOrNullResult();
    }

}