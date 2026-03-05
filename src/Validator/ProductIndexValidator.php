<?php
namespace App\Validator;

use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Validation;
use App\Dto\Product\ProductIndexDto;

class ProductIndexValidator
{
    private ValidatorInterface $validator;

    public function __construct(ValidatorInterface $validator)
    {
        $this->validator = $validator;
    }

    public function validate(array | null $input): ?ProductIndexDto
    {
        $dto = new ProductIndexDto(
            $input['category'] ?? null,
            $input['search'] ?? null,
            isset($input['perPage']) ? (int)$input['perPage'] : null,
            isset($input['page']) ? (int)$input['page'] : null
        );

        $constraints = new Assert\Collection([
            'category' => [new Assert\Type('string'), new Assert\Optional()],
            'search' => [new Assert\Type('string'), new Assert\Optional()],
            'perPage' => [new Assert\Type('integer'), new Assert\GreaterThan(0), new Assert\Optional()],
            'page' => [new Assert\Type('integer'), new Assert\GreaterThan(0), new Assert\Optional()],
        ]);

        $violations = $this->validator->validate($input, $constraints);

        if (count($violations) > 0) {
            throw new \InvalidArgumentException('Некорректные входные данные');
        }

        return $dto;
    }
}