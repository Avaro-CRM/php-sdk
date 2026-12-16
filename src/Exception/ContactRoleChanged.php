<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Exception;

use Avaro\Sdk\Company\AddressContactRole;

/**
 * 409 role-changed: the contact role had another revision than expected,
 * e.g. it was changed in Avaro meanwhile. current is the role as it is,
 * with revision, contact, time and author of the last change.
 */
final class ContactRoleChanged extends Conflict
{
    public function __construct(Problem $problem, public readonly ?AddressContactRole $current = null)
    {
        parent::__construct($problem);
    }
}
