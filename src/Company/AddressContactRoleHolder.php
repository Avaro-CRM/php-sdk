<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Company;

/**
 * A contact person holding a contact role: id is its public ID in Avaro
 * (as AddressContact::$id), externalId its ID in the client's system, null
 * without one.
 */
final class AddressContactRoleHolder
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $externalId,
    ) {}
}
