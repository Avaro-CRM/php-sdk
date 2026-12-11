<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

use Avaro\Sdk\Model\Data;

/**
 * The payment of a shop order. Pending until the money is in, Paid, or
 * Failed when the provider refused to start (the order exists anyway).
 * While pending for an online method, redirectUrl leads to the provider.
 */
final class Payment
{
    public function __construct(
        public readonly string $method,
        public readonly string $status,
        public readonly ?string $redirectUrl,
        public readonly ?string $instructions,
        public readonly ?string $reference,
    ) {}

    public static function fromData(Data $data): self
    {
        return new self($data->string('method'), $data->string('status'), $data->optString('redirectUrl'), $data->optString('instructions'), $data->optString('reference'));
    }

    public function paid(): bool
    {
        return 'Paid' === $this->status;
    }

    public function pending(): bool
    {
        return 'Pending' === $this->status;
    }
}
