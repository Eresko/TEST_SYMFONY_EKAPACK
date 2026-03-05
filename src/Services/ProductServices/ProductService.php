<?php
declare(strict_types=1);

namespace App\Services\ProductServices;

use Carbon\Carbon;
use Illuminate\Support\Arr;
use App\Repository\ProductRepository;
use App\Dto\Product\ProductIndexDto;
use Illuminate\Pagination\LengthAwarePaginator;
use Doctrine\Common\Collections\ArrayCollection;
use App\Dto\Product\ProductResponse;

/**
 * Сервис для пробуктов
 */
class ProductService
{

    public function __construct(
        private ProductRepository         $productRepository,

    )
    {
    }

    public function getByFilter(ProductIndexDto $dto):array {
        $collection = $this->productRepository->getByFilterAndSearch($dto);

        $perPage = $dto->getPerPage() ?? 10;
        $page = $dto->getPage() ?? 1;

        $total = $collection->count();

        $skip = ($page - 1) * $perPage;
        $itemsForPage = $collection->slice($skip, $perPage);

        $item = [];
        foreach ($itemsForPage as $product) {
            $item[] = new ProductResponse(
                $product->getId(),
                $product->getName(),
                $product->getSku(),
                (float)$product->getPrice(),
                $product->getStockQuantity(),
                $product->getCategory(),
                Carbon::parse($product->getCreatedAt())->format('d:m:Y H:i:s'),
                Carbon::parse($product->getUpdatedAt())->format('d:m:Y H:i:s'),

            );
        }
        return [
            'items' => $item,
            'total' => $total,
            'perPage' => $perPage,
            'currentPage' => $page,
            'lastPage' => ceil($total / $perPage),
            'path' => ""
        ];
    }

}