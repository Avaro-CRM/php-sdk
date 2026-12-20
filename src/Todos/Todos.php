<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Avaro\Sdk\Todos;

use Avaro\Sdk\Http\Resource;
use Avaro\Sdk\Model\Page;

/**
 * The module todos. Every call acts for one user: use $avaro->asUser($id)
 * for a user of the client's external system (token exchange) or an
 * employee token as BearerToken.
 */
final class Todos extends Resource
{
    public function todos(): TodoList
    {
        return new TodoList($this->transport);
    }

    /** @return list<QueueRef> All queues, including archived ones. */
    public function queues(): array
    {
        $data = $this->transport->send('GET', '/todos/queues')->data();

        return array_map(QueueRef::fromData(...), $data->list('data'));
    }

    /**
     * A new active queue. Tenant admins only; a taken name throws
     * `Exception\Conflict` (slug `name-taken`).
     */
    public function createQueue(string $name): QueueRef
    {
        return QueueRef::fromData($this->transport->send('POST', '/todos/queues', json: ['name' => $name])->data());
    }

    /** Rename, archive or reactivate a queue; null leaves a field unchanged. Tenant admins only. */
    public function updateQueue(string $id, ?string $name = null, ?bool $archived = null): QueueRef
    {
        return QueueRef::fromData($this->transport->send('PATCH', '/todos/queues/' . rawurlencode($id),
            json: self::changes($name, $archived), headers: ['Content-Type' => 'application/merge-patch+json'])->data());
    }

    /** A new active phase at the end of the order. Tenant admins only. */
    public function createPhase(string $name): PhaseRef
    {
        return PhaseRef::fromData($this->transport->send('POST', '/todos/phases', json: ['name' => $name])->data());
    }

    /** Rename, archive or reactivate a phase; null leaves a field unchanged. Tenant admins only. */
    public function updatePhase(string $id, ?string $name = null, ?bool $archived = null): PhaseRef
    {
        return PhaseRef::fromData($this->transport->send('PATCH', '/todos/phases/' . rawurlencode($id),
            json: self::changes($name, $archived), headers: ['Content-Type' => 'application/merge-patch+json'])->data());
    }

    /**
     * The new order of all phases, first phase first. Tenant admins only.
     *
     * @param list<string> $ids
     * @return list<PhaseRef>
     */
    public function sortPhases(array $ids): array
    {
        $data = $this->transport->send('PUT', '/todos/phases/order', json: ['ids' => $ids])->data();

        return array_map(PhaseRef::fromData(...), $data->list('data'));
    }

    /** @return array{name?: string, archived?: bool} */
    private static function changes(?string $name, ?bool $archived): array
    {
        return array_filter(['name' => $name, 'archived' => $archived], static fn(mixed $value): bool => null !== $value);
    }

    /** @return list<PhaseRef> All phases in their configured order, including archived ones. */
    public function phases(): array
    {
        $data = $this->transport->send('GET', '/todos/phases')->data();

        return array_map(PhaseRef::fromData(...), $data->list('data'));
    }

    /**
     * Active members of the tenant a todo can be assigned to, by name.
     *
     * @return Page<UserRef>
     */
    public function assignees(?int $limit = null, ?string $cursor = null): Page
    {
        $data = $this->transport->send('GET', '/todos/assignees', ['limit' => $limit, 'cursor' => $cursor])->data();

        return new Page(array_map(UserRef::fromData(...), $data->list('data')), $data->optString('next'));
    }
}
