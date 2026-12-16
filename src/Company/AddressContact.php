<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Company;

use Avaro\Sdk\Model\Data;

/**
 * A contact person of an address in the CRM; only with
 * Addresses::get(..., contacts: true). Only active contacts outside the
 * trash are listed. id is the public ID of the contact in Avaro; position is
 * the job position, e.g. Geschäftsführung. externalId is the ID of the
 * contact in the client's own system (see Addresses::provisionContact()),
 * null when it has none; IDs of other systems are never shown. roles are the
 * keys of the contact roles it holds at the address in the client's system,
 * e.g. ['Main'] (see Address::$contactRoles).
 */
final class AddressContact
{
    /**
     * @param list<AddressContactField> $fields
     * @param list<string>              $roles
     */
    public function __construct(
        public readonly string $id,
        public readonly ?string $title,
        public readonly ?string $firstName,
        public readonly ?string $lastName,
        public readonly ?string $position,
        public readonly array $fields = [],
        public readonly ?string $externalId = null,
        public readonly array $roles = [],
    ) {}

    /** Whether the contact holds the role with this key, e.g. Main. */
    public function hasRole(string $role): bool
    {
        return \in_array($role, $this->roles, true);
    }

    /** First and last name, e.g. "Erika Muster"; the title is left out. Empty when neither is known. */
    public function name(): string
    {
        return trim(($this->firstName ?? '') . ' ' . ($this->lastName ?? ''));
    }

    /** The primary email address, else the first one; null without any. */
    public function email(): ?string
    {
        return $this->preferred(AddressContactField::EMAIL);
    }

    /** The primary phone number, else the first one, else the primary or first mobile number; null without any. */
    public function phone(): ?string
    {
        return $this->preferred(AddressContactField::PHONE) ?? $this->preferred(AddressContactField::MOBILE);
    }

    /**
     * The fields of a type, e.g. AddressContactField::EMAIL.
     *
     * @return list<AddressContactField>
     */
    public function fieldsOfType(string $type): array
    {
        return array_values(array_filter($this->fields, fn(AddressContactField $field) => $field->type === $type));
    }

    /**
     * @param list<string> $roles keys of the contact roles it holds
     */
    public static function fromData(Data $data, array $roles = []): self
    {
        return new self(
            $data->string('id'),
            $data->optString('title'),
            $data->optString('firstName'),
            $data->optString('lastName'),
            $data->optString('position'),
            array_map(AddressContactField::fromData(...), $data->optList('fields') ?? []),
            $data->optString('externalId'),
            $roles,
        );
    }

    private function preferred(string $type): ?string
    {
        $fields = array_filter($this->fieldsOfType($type), fn(AddressContactField $field) => null !== $field->value && '' !== $field->value);

        foreach ($fields as $field) {
            if ($field->primary) {
                return $field->value;
            }
        }

        $first = reset($fields);

        return false === $first ? null : $first->value;
    }
}
