<?php

namespace App\Repository;

use App\Dto\Product\ProductIndexDto;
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
use Doctrine\Common\Collections\ArrayCollection;
/**
 * @extends ServiceEntityRepository<Athlete>
 */
class ProductRepository extends ServiceEntityRepository
{


    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function getByFilterAndSearch(ProductIndexDto $dto):array
    {
        $query = $this->createQueryBuilder('product');

        if ($dto->getCategory()) {
            $query->andWhere('product.product = :category')
                ->setParameter('category', $dto->getCategory());
        }
        if ($dto->getSearch()) {
            $search = '%' . $dto->getSearch() . '%';
            $query->andWhere(
                $query->expr()->orX(
                    $query->expr()->like('entity.name', ':search'),
                    $query->expr()->like('entity.sku', ':search')
                )
            );
            $query->setParameter('search', $search);
        }

        return $query->orderBy('product.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

}