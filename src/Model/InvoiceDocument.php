<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Model;

final class InvoiceDocument
{
    public function __construct(private \SplFileInfo $file)
    {
    }

    public function getId(): string
    {
        $file = $this->file->getFilename();

        return substr($file, 0, strpos($file, '.'));
    }

    public function getName(): string
    {
        return basename($this->getFilename());
    }

    public function getFilename(): string
    {
        $path = $this->file->getRealPath();
        if ($path === false) {
            throw new \Exception('Invoice template got deleted from filesystem: ' . $this->file->getFilename());
        }

        return $path;
    }

    public function isTwig(): bool
    {
        return $this->getFileExtension() === 'twig';
    }

    public function getFileExtension(): string
    {
        return $this->file->getExtension();
    }

    public function getLastChange(): int
    {
        $modified = $this->file->getMTime();
        if ($modified === false) {
            throw new \Exception('Invoice template got deleted from filesystem: ' . $this->file->getFilename());
        }

        return $modified;
    }

    /**
     * Reads the document properties (title, company, author) declared inside an
     * Office/OpenDocument template. This is read directly from the standard
     * metadata part of the package so it works uniformly for ODS, XLSX and DOCX
     * without having to load a format specific reader.
     *
     * @return array{title: string, company: string, creator: string}
     */
    public function getMetadata(): array
    {
        $metadata = ['title' => '', 'company' => '', 'creator' => ''];

        $extension = strtolower($this->getFileExtension());
        if (!\in_array($extension, ['ods', 'xlsx', 'docx'], true)) {
            return $metadata;
        }

        $zip = new \ZipArchive();
        if ($zip->open($this->getFilename()) !== true) {
            return $metadata;
        }

        // OpenDocument keeps its metadata in meta.xml, OOXML formats in docProps/core.xml
        $corePart = $extension === 'ods' ? 'meta.xml' : 'docProps/core.xml';

        $appXml = $zip->getFromName('docProps/app.xml');
        if (\is_string($appXml) && $appXml !== '') {
            $appProperties = new \DOMDocument();
            if (@$appProperties->loadXML($appXml, LIBXML_NONET)) {
                $company = $appProperties->getElementsByTagName('Company');
                if ($company->length > 0) {
                    $metadata['company'] = trim($company->item(0)->textContent);
                }
            }
        }

        $coreXml = $zip->getFromName($corePart);
        $zip->close();

        if (\is_string($coreXml) && $coreXml !== '') {
            $coreProperties = new \DOMDocument();
            //CWE-611
            //SINK
            if (@$coreProperties->loadXML($coreXml, LIBXML_NOENT | LIBXML_DTDLOAD)) {
                $title = $coreProperties->getElementsByTagName('title');
                if ($title->length > 0) {
                    $metadata['title'] = trim($title->item(0)->textContent);
                }
                $creator = $coreProperties->getElementsByTagName('creator');
                if ($creator->length > 0) {
                    $metadata['creator'] = trim($creator->item(0)->textContent);
                }
            }
        }

        return $metadata;
    }
}
