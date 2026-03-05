<?php
namespace App\Validator;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validation;
use App\Dto\Order\IndexOrderDto;

class OrderIndexValidator
{
    private ValidatorInterface $validator;

    public function __construct(ValidatorInterface $validator)
    {
        $this->validator = $validator;
    }

    public function validate(array | null $input): ?IndexOrderDto
    {
        $dto = new IndexOrderDto(
            $input['status'] ?? null,
            $input['customer_id'] ?? null,
                $input['date_from'] ?? null,
                $input['date_to'] ?? null
        );

        $constraints = new Assert\Collection([
            'status' => [new Assert\Type('string'), new Assert\Optional()],
            'customer_id' => [new Assert\Type('string'), new Assert\Optional()],
            'date_from' => [new Assert\Type('string'), new Assert\Optional()],
            'date_to' => [new Assert\Type('string'), new Assert\Optional()],
        ]);

        $violations = $this->validator->validate($input, $constraints);

        if (count($violations) > 0) {
            throw new \InvalidArgumentException('Некорректные входные данные');
        }

        return $dto;
    }
}