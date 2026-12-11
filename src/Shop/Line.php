<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

/**
 * A product and its quantity in pieces for a quote or an order. A voucher
 * carries its face value in gross cents as amount.
 */
final class Line
{
    public function __construct(
        public readonly string $productId,
        public readonly int|float $quantity,
        public readonly ?int $amount = null,
    ) {}

    /**
     * @return array{productId: string, quantity: int|float, amount?: int}
     */
    public function toArray(): array
    {
        return ['productId' => $this->productId, 'quantity' => $this->quantity] + (null === $this->amount ? [] : ['amount' => $this->amount]);
    }
}
