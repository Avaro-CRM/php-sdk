<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Company;

use Avaro\Sdk\Model\Data;

/**
 * A contact role of addresses as Addresses::defineContactRole() answers it:
 * its key in the client's system, title and whether it is single (at most
 * one contact per address). created is true when the call created it.
 */
final class ContactRoleDefinition
{
    public function __construct(
        public readonly string $role,
        public readonly string $title,
        public readonly bool $single,
        public readonly bool $created = false,
    ) {}

    public static function fromData(Data $data, bool $created = false): self
    {
        return new self($data->string('role'), $data->string('title'), $data->bool('single'), $created);
    }
}
