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

    private FinderInterface $finder;
    private Client $elasticaClient;
    protected EntityManagerInterface $entityManager;

    public function __construct(ManagerRegistry $registry, EntityManagerInterface $entityManager)
    {
        parent::__construct($registry, Product::class);
        $this->entityManager = $entityManager;
    }


    public function get():array
    {
        return $this->createQueryBuilder('product')
            ->orderBy('product.name', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function getByFilterAndSearch(ProductIndexDto $dto):ArrayCollection
    {
        $query = $this->createQueryBuilder('product');

        if ($dto->getCategory()) {
            $query->where('product.product = :category')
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

        return new ArrayCollection($query->orderBy('product.name', 'ASC')
            ->getQuery()
            ->getResult());
    }
    
    public function getProductById(int $id):?Product
    {
        return $this->createQueryBuilder('product')
            ->where('product.id = :id')
                ->setParameter('id', $id)
            ->orderBy('product.name', 'ASC')
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function decreaseStock(int $productId, int $quantity): bool
    {
        $updated = $this->entityManager->createQueryBuilder()
            ->update(Product::class, 'product')
            ->set('product.stock_quantity', 'product.stock_quantity - :quantity')
            ->where('product.id = :id')
            ->andWhere('product.stock_quantity >= :quantity')
            ->setParameter('id', $productId)
            ->setParameter('quantity', $quantity)
            ->getQuery()
            ->execute();

        return $updated > 0;
    }

}