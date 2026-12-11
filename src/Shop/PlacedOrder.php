<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

use Avaro\Sdk\Orders\OrderSummary;

/**
 * An order placed now, or before with the same key (repeated), with its
 * payment: send the customer to payment->redirectUrl when it is set.
 */
final class PlacedOrder
{
    public function __construct(
        public readonly OrderSummary $order,
        public readonly bool $repeated,
        public readonly Payment $payment,
    ) {}
}
