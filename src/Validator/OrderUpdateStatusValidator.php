<?php
namespace App\Validator;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use App\Enums\StatusOrderEnum;

class OrderUpdateStatusValidator
{
    private ValidatorInterface $validator;

    public function __construct(ValidatorInterface $validator)
    {
        $this->validator = $validator;
    }

    public function validate(?array $input): ?string
    {
        if ($input === null || !isset($input['status'])) {
            return null;
        }

        $allowedStatuses = [
            StatusOrderEnum::NEW->value,
            StatusOrderEnum::CONFIRMED->value,
            StatusOrderEnum::PROCESSING->value,
            StatusOrderEnum::SHIPPED->value,
            StatusOrderEnum::COMPLETED->value,
        ];

        $constraints = new Assert\Collection([
            'status' => [
                new Assert\Type('string'),
                new Assert\NotNull(),
                new Assert\Choice(choices: $allowedStatuses), 
            ],
        ]);

        $violations = $this->validator->validate(
            ['status' => $input['status']],
            $constraints
        );

        if (count($violations) > 0) {
            throw new \InvalidArgumentException('Некорректные входные данные: ' . $violations[0]->getMessage());
        }

        return $input['status'];
    }
}