<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Company;

/**
 * A tag of a tag field that the client's system fills, with its ID in that
 * system: Avaro links the tag by the ID, so a new title renames it and the
 * tag keeps its Avaro ID. For AddressData::externalTags() and
 * Addresses::syncExternalTags().
 *
 *     new ExternalTag($trade->publicId, 'Sanitär');
 */
final class ExternalTag
{
    public function __construct(
        public readonly string $externalId,
        public readonly string $title,
    ) {}

    /**
     * @return array{externalId: string, title: string}
     */
    public function toArray(): array
    {
        return ['externalId' => $this->externalId, 'title' => $this->title];
    }
}
