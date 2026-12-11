<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

use Avaro\Sdk\Http\Resource;

/**
 * Calculates a cart for the signed-in customer, or for a guest when the
 * channel allows guest orders, writing nothing.
 */
final class Quotes extends Resource
{
    /**
     * @throws \Avaro\Sdk\Exception\Unauthorized without a customer token on a channel without guest orders
     */
    public function create(QuoteRequest $request): Quote
    {
        return Quote::fromData($this->transport->send('POST', '/shop/quotes', json: $request->toArray(), customerToken: $this->customerToken)->data());
    }
}
