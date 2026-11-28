<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Company;

/**
 * Master data of a company to provision. Only the name is required; a field
 * that is not set stays as it is in Avaro, null clears it. The customer
 * number links an existing address the first time and cannot be cleared.
 * externalTags() replaces the address's tags in a tag field that the
 * client's system fills.
 *
 *     $data = AddressData::named('Muster Bau GmbH')
 *         ->customerNumber('10042')
 *         ->location('Hauptstraße', '1', '26122', 'Oldenburg', 'DE')
 *         ->email('info@muster-bau.example')
 *         ->externalTags('Trades', 'Gewerke', [new ExternalTag($tradeId, 'Sanitär')]);
 */
final class AddressData
{
    /**
     * @param array<string, string|null> $fields
     * @param array<string, array{field: string, title: string, tags: list<array{externalId: string, title: string}>}> $externalTags by field key
     */
    private function __construct(private readonly string $name, private readonly array $fields = [], private readonly array $externalTags = []) {}

    public static function named(string $name): self
    {
        return new self($name);
    }

    public function customerNumber(string $customerNumber): self
    {
        return $this->with('customerNumber', $customerNumber);
    }

    public function email(?string $email): self
    {
        return $this->with('email', $email);
    }

    public function phone(?string $phone): self
    {
        return $this->with('phone', $phone);
    }

    public function website(?string $website): self
    {
        return $this->with('website', $website);
    }

    /**
     * The main location; country is an ISO 3166-1 alpha-2 code such as DE.
     */
    public function location(?string $street, ?string $streetNumber, ?string $zipcode, ?string $city, ?string $country = null): self
    {
        return $this->with('street', $street)->with('streetNumber', $streetNumber)->with('zipcode', $zipcode)->with('city', $city)->with('country', $country);
    }

    /**
     * The address's tags in a tag field of the client's system, replacing
     * the ones it has there (also when changed in Avaro); [] removes all.
     * Avaro finds the field by $field, a key per system such as Trades; the
     * first time it adopts the one tag field titled $title or creates it.
     * Each tag is found by its external ID, created when missing and
     * renamed when its title changed. Calling it again for the same field
     * replaces the tags set before.
     *
     * @param list<ExternalTag> $tags each external ID once
     */
    public function externalTags(string $field, string $title, array $tags): self
    {
        $list = array_map(fn(ExternalTag $tag): array => $tag->toArray(), $tags);

        $externalTags = $this->externalTags;
        $externalTags[$field] = ['field' => $field, 'title' => $title, 'tags' => $list];

        return new self($this->name, $this->fields, $externalTags);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return ['name' => $this->name] + $this->fields + ([] === $this->externalTags ? [] : ['externalTags' => array_values($this->externalTags)]);
    }

    private function with(string $field, ?string $value): self
    {
        return new self($this->name, [$field => $value] + $this->fields, $this->externalTags);
    }
}
