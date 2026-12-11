<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Shop;

/**
 * The buyer of a guest order; Avaro creates an address with a contact.
 * A company makes it a company address. Salutation: Mr, Ms or Diverse.
 */
final class GuestCustomer
{
    public function __construct(
        public readonly string $lastName,
        public readonly string $email,
        public readonly string $street,
        public readonly string $postalCode,
        public readonly string $city,
        public readonly ?string $firstName = null,
        public readonly ?string $salutation = null,
        public readonly ?string $company = null,
        public readonly ?string $houseNumber = null,
        public readonly ?string $addition = null,
        public readonly string $country = 'DE',
        public readonly ?string $phone = null,
    ) {}

    /**
     * @return array<string, string|null>
     */
    public function toArray(): array
    {
        return array_filter([
            'salutation' => $this->salutation,
            'company' => $this->company,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
            'street' => $this->street,
            'houseNumber' => $this->houseNumber,
            'addition' => $this->addition,
            'postalCode' => $this->postalCode,
            'city' => $this->city,
            'country' => $this->country,
            'email' => $this->email,
            'phone' => $this->phone,
        ], static fn(?string $value): bool => null !== $value && '' !== $value);
    }
}
