<?php
namespace App\Enums;

enum AllowTransactionEnum: string
{
    case NEW = 'NEW';
    case CONFIRMED = 'CONFIRMED';
    case PROCESSING = 'PROCESSING';
    case SHIPPED = 'SHIPPED';
    case COMPLETED = 'COMPLETED';
    case CANCELLED = 'CANCELLED';

    public static function getTransitions(): array
    {
        return [
            self::NEW->value => [self::CONFIRMED->value, self::CANCELLED->value],
            self::CONFIRMED->value => [self::PROCESSING->value, self::CANCELLED->value],
            self::PROCESSING->value => [self::SHIPPED->value, self::CANCELLED->value],
            self::SHIPPED->value => [self::COMPLETED->value],
            self::COMPLETED->value => [],
            self::CANCELLED->value => [],
        ];
    }
    public function nextPossibleStatuses(): array
    {
        return self::getTransitions()[$this] ?? [];
    }
}