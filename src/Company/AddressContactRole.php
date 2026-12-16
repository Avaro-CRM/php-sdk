<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Company;

use Avaro\Sdk\Model\Data;
use DateTimeImmutable;

/**
 * A contact role of an address, e.g. the main contact; only with
 * Addresses::get(..., contacts: true) or from Addresses::setContactRole().
 * role is the key of the role in the client's own system (e.g. Main), null
 * when the system has no key for it. A single role has at most one contact.
 *
 * revision counts every change of the role at the address (0: never set);
 * changedAt and the author belong to the last change: changedByType is
 * User (in Avaro) or System (through the API, changedBySystem is its key).
 * Compare revisions to tell which side changed the role last.
 */
final class AddressContactRole
{
    public const USER = 'User';
    public const SYSTEM = 'System';

    /**
     * @param list<AddressContactRoleHolder> $contacts
     */
    public function __construct(
        public readonly ?string $role,
        public readonly string $title,
        public readonly bool $single,
        public readonly array $contacts,
        public readonly int $revision,
        public readonly ?DateTimeImmutable $changedAt = null,
        public readonly ?string $changedByType = null,
        public readonly ?string $changedBySystem = null,
        public readonly ?string $changedByUserId = null,
    ) {}

    /** The contact of a single role, null when nobody holds it. */
    public function contact(): ?AddressContactRoleHolder
    {
        return $this->contacts[0] ?? null;
    }

    /** The ID of the contact in the client's system, null when nobody or a contact without one holds the role. */
    public function contactExternalId(): ?string
    {
        return $this->contact()?->externalId;
    }

    /** Whether the system with this key made the last change, e.g. to skip the echo of its own write. */
    public function changedBy(string $system): bool
    {
        return self::SYSTEM === $this->changedByType && $system === $this->changedBySystem;
    }

    public static function fromData(Data $data): self
    {
        $author = $data->optData('changedBy');

        return new self(
            $data->optString('role'),
            $data->string('title'),
            $data->bool('single'),
            array_map(fn(Data $contact) => new AddressContactRoleHolder($contact->string('id'), $contact->optString('externalId')), $data->list('contacts')),
            $data->int('revision'),
            $data->optDateTime('changedAt'),
            $author?->string('type'),
            $author?->optString('system'),
            $author?->optString('userId'),
        );
    }
}
