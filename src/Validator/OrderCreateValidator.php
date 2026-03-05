<?php
namespace App\Validator;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validation;
use App\Dto\Order\CreateOrderDto;

class OrderCreateValidator
{
    private ValidatorInterface $validator;

    public function __construct(ValidatorInterface $validator)
    {
        $this->validator = $validator;
    }

    public function validate(array | null $input): ?CreateOrderDto
    {



        $constraints = new Assert\Collection([
            'customer_id' => [
                new Assert\NotNull(),
                new Assert\Type('integer')
            ],
            'items' => [
                new Assert\NotNull(),
                new Assert\Type('array'),
                new Assert\Count(min: 1),
            ],
        ]);

        $violations = $this->validator->validate($input, $constraints);
        if (count($violations) > 0) {
            throw new \InvalidArgumentException('Некорректные входные данные');
        }
        /**
         * валидируем вложенные элементы
         */
        foreach ($input['items'] as $index => $item) {
            $itemConstraints = new Assert\Collection([
                'product_id' => [
                    new Assert\NotNull(),
                    new Assert\Type('integer')
                ],
                'quantity' => [
                    new Assert\NotNull(),
                    new Assert\Type('integer'),
                    new Assert\GreaterThan(0),
                ],
            ]);

            $violationsItem = $this->validator->validate($item, $itemConstraints);
            if (count($violationsItem) > 0) {
                throw new \InvalidArgumentException("Некорректные данные товара в позиции #$index");
            }
        }
        $dto = new CreateOrderDto(
            $input['customer_id'] ?? null,
            $input['items'] ?? null
        );

        return $dto;
    }
}