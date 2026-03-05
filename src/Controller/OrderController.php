<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Nelmio\ApiDocBundle\Attribute\Model;
use Nelmio\ApiDocBundle\Attribute\Security;
use OpenApi\Attributes as OA;
use App\Services\OrderServices\OrderService;
use App\Validator\OrderIndexValidator;
use App\Validator\OrderCreateValidator;
use App\Validator\OrderUpdateStatusValidator;

final class OrderController extends AbstractController
{
    public function __construct(
        private OrderService         $orderService,

    )
    {
    }
    #[OA\Get(
        tags: ["Заказы"],
        summary: "Получение списка заказов",
        operationId: "getOrders",
        parameters: [
            new OA\Parameter(
                name: "status",
                in: "query",
                description: "Статус заказа",
                required: false,
                schema: new OA\Schema(
                    type: "string",
                    enum: ["NEW", "CONFIRMED", "PROCESSING", "SHIPPED", "COMPLETED"]
                )
            ),
            new OA\Parameter(
                name: "customer_id",
                in: "query",
                description: "ID клиента",
                required: false,
                schema: new OA\Schema(
                    type: "integer"
                )
            ),
            new OA\Parameter(
                name: "date_from",
                in: "query",
                description: "Дата начала периода (YYYY-MM-DD)",
                required: false,
                schema: new OA\Schema(
                    type: "string",
                    format: "date"
                )
            ),
            new OA\Parameter(
                name: "date_to",
                in: "query",
                description: "Дата окончания периода (YYYY-MM-DD)",
                required: false,
                schema: new OA\Schema(
                    type: "string",
                    format: "date"
                )
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Список заказов",
                content: new OA\JsonContent(
                    type: "array",
                    items: new OA\Items(
                        type: "object",
                        properties: [
                            new OA\Property(property: "id", type: "integer", example: 10),
                            new OA\Property(property: "status", type: "string", example: "NEW"),
                            new OA\Property(property: "customer", type: "string", example: "Miss Haylee Welch I"),
                            new OA\Property(property: "totalPriceAmount", type: "number", format: "float", example: 388.86),
                            new OA\Property(property: "shippedAt", type: "string", format: "date-time", nullable: true, example: null),
                            new OA\Property(property: "confirmedAt", type: "string", format: "date-time", nullable: true, example: null),
                            new OA\Property(
                                property: "items",
                                type: "array",
                                items: new OA\Items(
                                    type: "object",
                                    properties: [
                                        new OA\Property(property: "productName", type: "string", example: "nihil et est"),
                                        new OA\Property(property: "quantity", type: "integer", example: 1),
                                        new OA\Property(property: "unitPrice", type: "string", example: "388.86"),
                                        new OA\Property(property: "totalPrice", type: "number", format: "float", example: 388.86)
                                    ]
                                )
                            )
                        ]
                    )
                )
            )
        ]
    )]
    public function index(Request $request, OrderIndexValidator $validator): JsonResponse
    {
        $input = json_decode($request->getContent(), true);

        try {
            $dto = $validator->validate($input);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['error' => 'Некорректные данные'], 422);
        }
        $orders = $this->orderService->getOrders($dto);
        return new JsonResponse($orders);
    }

    #[OA\Post(
        tags: ["Заказы"],
        summary: "Создание нового заказа",
        operationId: "createOrder",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["customer_id", "items"],
                properties: [
                    new OA\Property(
                        property: "customer_id",
                        type: "integer",
                        example: 1,
                        description: "ID клиента"
                    ),
                    new OA\Property(
                        property: "items",
                        type: "array",
                        minItems: 1,
                        items: new OA\Items(
                            type: "object",
                            required: ["product_id", "quantity"],
                            properties: [
                                new OA\Property(
                                    property: "product_id",
                                    type: "integer",
                                    example: 10,
                                    description: "ID товара"
                                ),
                                new OA\Property(
                                    property: "quantity",
                                    type: "integer",
                                    minimum: 1,
                                    example: 2,
                                    description: "Количество товара"
                                )
                            ]
                        )
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: "Заказ успешно создан",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "order_id",
                            type: "integer",
                            example: 7
                        ),
                        new OA\Property(
                            property: "status",
                            type: "string",
                            example: "успешно создан"
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Ошибка создания заказа",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "status",
                            type: "string",
                            example: "error"
                        ),
                        new OA\Property(
                            property: "message",
                            type: "string",
                            example: "Недостаточно товаров для продукта iPhone"
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Ошибка валидации"
            )
        ]
    )]
    public function store(Request $request, OrderCreateValidator $validator): JsonResponse
    {

        $input = json_decode($request->getContent(), true);

        try {
            $dto = $validator->validate($input);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['error' => 'Некорректные данные'], 422);
        }
        $result = $this->orderService->createOrder($dto);
        return new JsonResponse($result,201);
    }

    #[OA\Get(
        tags: ["Заказы"],
        summary: "Получение заказа по ID",
        operationId: "getOrderById",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID заказа",
                schema: new OA\Schema(
                    type: "integer",
                    example: 8
                )
            )
        ],
        responses: [
            new OA\Response(
                response: 201,
                description: "Заказ успешно создан",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "id", type: "integer", example: 11),
                        new OA\Property(property: "status", type: "string", example: "CONFIRMED"),
                        new OA\Property(property: "customer", type: "string", example: "Rudolph Gislason"),
                        new OA\Property(property: "totalPriceAmount", type: "number", format: "float", example: 694.26),
                        new OA\Property(property: "shippedAt", type: "string", format: "date-time", nullable: true, example: null),
                        new OA\Property(property: "confirmedAt", type: "string", format: "date-time", nullable: true, example: null),
                        new OA\Property(
                            property: "items",
                            type: "array",
                            items: new OA\Items(
                                type: "object",
                                properties: [
                                    new OA\Property(property: "productName", type: "string", example: "quos accusantium eaque"),
                                    new OA\Property(property: "quantity", type: "integer", example: 3),
                                    new OA\Property(property: "unitPrice", type: "string", example: "127.77"),
                                    new OA\Property(property: "totalPrice", type: "number", format: "float", example: 383.31)
                                ]
                            )
                        )
                    ]
                )
            ),
            new OA\Response(
                response: 400,
                description: "Ошибка создания заказа",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "error"),
                        new OA\Property(property: "message", type: "string", example: "Недостаточно товаров для продукта iPhone")
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: "Ошибка валидации",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "string", example: "error"),
                        new OA\Property(property: "message", type: "string", example: "Некорректные данные")
                    ]
                )
            )
        ]
    )]
    public function show($id): JsonResponse
    {

        $result = $this->orderService->getOrderById((int)$id);
        return new JsonResponse($result,201);
    }

    #[OA\Patch(
        tags: ["Заказы"],
        summary: "Обновление статуса заказа",
        operationId: "updateOrderStatus",
        parameters: [
            new OA\Parameter(
                name: "id",
                in: "path",
                required: true,
                description: "ID заказа",
                schema: new OA\Schema(
                    type: "integer",
                    example: 1
                )
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                type: "object",
                required: ["status"],
                properties: [
                    new OA\Property(
                        property: "status",
                        type: "string",
                        description: "Новый статус заказа",
                        enum: ["NEW","CONFIRMED","PROCESSING","SHIPPED","COMPLETED"],
                        example: "CONFIRMED"
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: "Статус успешно обновлен",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "status", type: "boolean", example: true)
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: "Заказ не найден",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(property: "message", type: "string", example: "Заказ не найден")
                    ]
                )
            ),
            new OA\Response(
                response: 500,
                description: "Ошибка обновления статуса",
                content: new OA\JsonContent(
                    type: "object",
                    properties: [
                        new OA\Property(
                            property: "message",
                            type: "string",
                            example: "Недопустимый переход из CONFIRMED в CONFIRMED"
                        )
                    ]
                )
            )
        ]
    )]
    public function updateStatus(Request $request, OrderUpdateStatusValidator $validator,$id):JsonResponse
    {
        $input = json_decode($request->getContent(), true);

        try {
            $status = $validator->validate($input);
        } catch (\InvalidArgumentException $e) {
            return new JsonResponse(['error' => 'Некорректные данные ' . $e], 422);
        }
        $result = $this->orderService->updateStatusById($id, $status);
        return new JsonResponse($result,200);
    }
}
