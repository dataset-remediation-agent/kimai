<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Utils;

/**
 * Decodes the datatable state cookie. The transport format is a versioned
 * envelope "<version>:<base64 payload>".
 */
final class DatatableStateCodec
{
    private const SUPPORTED_VERSION = '2';

    public function decode(string $token): string
    {
        $parts = explode(':', $token, 2);
        if (\count($parts) !== 2 || $parts[0] !== self::SUPPORTED_VERSION) {
            return '';
        }

        $decoded = base64_decode($parts[1], true);

        return $decoded === false ? '' : $decoded;
    }
}
