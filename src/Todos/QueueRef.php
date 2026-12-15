<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Todos;

use Avaro\Sdk\Model\Data;

final class QueueRef
{
    public function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly bool $archived,
    ) {}

    public static function fromData(Data $data): self
    {
        return new self($data->string('id'), $data->string('name'), $data->bool('archived'));
    }
}
