<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

use Avaro\Sdk\Model\Data;

/**
 * A product sold as a value voucher: fixed amounts, or any amount between
 * min and max when free. Amounts are gross cents.
 */
final class VoucherOffer
{
    /**
     * @param list<int> $amounts
     */
    public function __construct(
        public readonly array $amounts,
        public readonly bool $free,
        public readonly ?int $min,
        public readonly ?int $max,
    ) {}

    public static function fromData(Data $data): self
    {
        $amounts = $data->values['amounts'] ?? [];

        if (!\is_array($amounts) || !array_is_list($amounts) || [] !== array_filter($amounts, static fn(mixed $amount): bool => !\is_int($amount))) {
            throw new \Avaro\Sdk\Exception\UnexpectedResponse('The voucher amounts must be a list of integers.');
        }

        /** @var list<int> $amounts */
        return new self($amounts, $data->bool('free'), $data->optInt('min'), $data->optInt('max'));
    }

    /** Whether a customer may buy a voucher of this amount. */
    public function allows(int $amount): bool
    {
        if (\in_array($amount, $this->amounts, true)) {
            return true;
        }

        return $this->free && $amount > 0 && (null === $this->min || $amount >= $this->min) && (null === $this->max || $amount <= $this->max);
    }
}
