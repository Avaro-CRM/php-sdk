<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

use Avaro\Sdk\Http\Resource;
use Avaro\Sdk\Orders\OrderSummary;
use InvalidArgumentException;

/**
 * Places orders for the signed-in customer, or for a guest when the
 * channel allows guest orders, and completes their online payments.
 */
final class ShopOrders extends Resource
{
    /**
     * The same key with the same body returns the order stored before.
     *
     * @param string $idempotencyKey printable ASCII, 8 to 128 characters, one per attempt
     *
     * @throws \Avaro\Sdk\Exception\TotalChanged        with the new quote
     * @throws \Avaro\Sdk\Exception\QuoteInvalid        with the quote and its problems
     * @throws \Avaro\Sdk\Exception\IdempotencyConflict
     * @throws \Avaro\Sdk\Exception\ValidationFailed    e.g. ConsentMissing, NotAllowed, a missing customer of a guest
     * @throws \Avaro\Sdk\Exception\Unauthorized        without a customer token on a channel without guest orders
     */
    public function place(OrderRequest $order, string $idempotencyKey): PlacedOrder
    {
        if (1 !== preg_match('/^[\x21-\x7E]{8,128}$/', $idempotencyKey)) {
            throw new InvalidArgumentException('An idempotency key is printable ASCII with 8 to 128 characters.');
        }

        $result = $this->transport->send('POST', '/shop/orders', json: $order->toArray(), headers: ['Idempotency-Key' => $idempotencyKey], customerToken: $this->customerToken);

        return new PlacedOrder(OrderSummary::fromData($result->data()), 200 === $result->status, Payment::fromData($result->data()->data('payment')));
    }

    /**
     * The payment of an order this client placed.
     *
     * @param string $orderId the order's public ID
     */
    public function payment(string $orderId): Payment
    {
        return Payment::fromData($this->transport->send('GET', '/shop/orders/' . self::segment($orderId) . '/payment')->data());
    }

    /**
     * Captures an online payment after the customer came back from the
     * provider; input is what the provider appended to the return URL.
     * A paid order answers Paid again.
     *
     * @param array<string, string> $input
     *
     * @throws \Avaro\Sdk\Exception\PaymentNotCompleted not approved yet, or the provider failed
     */
    public function completePayment(string $orderId, array $input = []): Payment
    {
        return Payment::fromData($this->transport->send('POST', '/shop/orders/' . self::segment($orderId) . '/payment/complete', json: $input)->data());
    }
}
