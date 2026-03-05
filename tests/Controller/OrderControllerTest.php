<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;

final class OrderControllerTest extends WebTestCase
{
    private KernelBrowser $client;
    private ProductRepository $productRepository;

    protected function setUp(): void
    {
        parent::setUp();

        // Создаем клиента один раз для всего теста
        $this->client = static::createClient();

        // В Symfony 6/7/8 правильно доставать сервисы через static::getContainer()
        // Это специальный тестовый контейнер, дающий доступ к приватным сервисам
        $this->productRepository = static::getContainer()->get(ProductRepository::class);
    }

    public function testCreateOrderSuccess(): void
    {
        // Сначала запоминаем остатки до запроса
        $originalStockProduct1 = $this->getProductStock(1);
        $originalStockProduct3 = $this->getProductStock(3);

        $payload = [
            'items' => [
                ['product_id' => 1, 'quantity' => 2],
                ['product_id' => 3, 'quantity' => 1],
            ],
            'customer_id' => 2
        ];

        // Используем $this->client, созданный в setUp
        $this->client->request(
            'POST',
            '/api/orders/',
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            json_encode($payload)
        );

        // Проверяем статус ответа
        $this->assertResponseStatusCodeSame(201);
        static::getContainer()->get('doctrine.orm.entity_manager')->clear();

        $responseData = json_decode($this->client->getResponse()->getContent(), true);

        $this->assertArrayHasKey('order_id', $responseData);
        $this->assertEquals('успешно создан', $responseData['status']);

        // Проверяем, что остатки на складе уменьшились
        $newStockProduct1 = $this->getProductStock(1);
        $newStockProduct3 = $this->getProductStock(3);

        $this->assertEquals($originalStockProduct1 - 2, $newStockProduct1);
        $this->assertEquals($originalStockProduct3 - 1, $newStockProduct3);
    }

    private function getProductStock(int $productId): int
    {
        $product = $this->productRepository->getProductById($productId);

        if (!$product) {
            $this->fail("Product with ID $productId not found in database.");
        }

        return $product->getStockQuantity();
    }
}