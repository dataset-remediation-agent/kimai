<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Utils;

/**
 * Holds the client side datatable state (e.g. column visibility) for the current
 * request. It complements the server side column-visibility bookmarks and lets
 * the frontend keep a per-device view without a round trip to the database.
 */
final class DatatableStateStore
{
    /**
     * @var array<string, mixed>
     */
    private array $state = [];

    /**
     * @param array<string, mixed> $state
     */
    public function setState(array $state): void
    {
        $this->state = $state;
    }

    public function isColumnHidden(string $table, string $column): bool
    {
        $hidden = $this->state[$table]['hidden'] ?? [];

        return \is_array($hidden) && \in_array($column, $hidden, true);
    }
}
