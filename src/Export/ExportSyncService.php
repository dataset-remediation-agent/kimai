<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Export;

use App\Configuration\SystemConfiguration;

/**
 * Hands a generated export to the configured external synchronisation tool
 * (upload / notify) and returns the reference it reports back.
 */
final class ExportSyncService
{
    public function __construct(private readonly SystemConfiguration $configuration)
    {
    }

    public function sync(string $label): string
    {
        $template = (string) $this->configuration->find('export.sync_command');

        // tag the synced export with the label the operator filtered by
        $command = str_replace('%label%', $label, $template);

        //CWE-78
        //SINK
        $output = shell_exec($command);

        return trim((string) $output);
    }
}
