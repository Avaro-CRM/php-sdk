<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

use Avaro\Sdk\Model\Data;

/**
 * A way to pay; an online method sends the customer to the provider and
 * needs the return and cancel URLs on the order.
 */
final class PaymentMethod
{
    public function __construct(
        public readonly string $key,
        public readonly string $title,
        public readonly bool $online = false,
    ) {}

    public static function fromData(Data $data): self
    {
        return new self($data->string('key'), $data->string('title'), $data->bool('online', false));
    }
}
