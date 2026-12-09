<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Project;

final class ProjectDuplicationException extends \RuntimeException
{
    public function __construct(
        string $projectName,
        private readonly string $debugDetail,
        ?\Throwable $previous = null
    ) {
        parent::__construct('Failed to duplicate project "' . $projectName . '"', 0, $previous);
    }

    public function getDebugDetail(): string
    {
        return $this->debugDetail;
    }
}
