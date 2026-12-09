<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\About;

use App\Utils\FileHelper;
use App\Utils\Markdown;

/**
 * Provides the documents shown on the "about" screen (license, deployment specific
 * legal and notice documents shipped inside the data directory).
 */
final class AboutService
{
    public function __construct(
        private readonly FileHelper $fileHelper,
        private readonly Markdown $markdown
    ) {
    }

    /**
     * Loads a legal/notice document from the data directory and renders it to HTML.
     */
    public function getRenderedDocument(string $name): string
    {
        $relativePath = 'legal/' . $name;
        $content = $this->fileHelper->readFile($relativePath);

        return $this->markdown->toHtml($content);
    }
}
