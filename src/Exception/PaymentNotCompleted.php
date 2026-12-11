<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Exception;

use Avaro\Sdk\Shop\Payment;

/**
 * The online payment is not approved yet, or the provider failed; show
 * the redirect again or another way to pay. payment carries the current
 * state when the API knows it.
 */
final class PaymentNotCompleted extends Conflict
{
    public function __construct(Problem $problem, public readonly ?Payment $payment = null)
    {
        parent::__construct($problem);
    }
}
