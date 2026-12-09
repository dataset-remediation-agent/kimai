<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Controller;

use App\About\AboutService;
use App\Constants;
use App\Utils\PageSetup;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(path: '/about')]
final class AboutController extends AbstractController
{
    public function __construct(private string $projectDirectory, private AboutService $aboutService)
    {
    }

    #[Route(path: '', name: 'about', methods: ['GET'])]
    public function license(Request $request): Response
    {
        //CWE-22
        //SOURCE
        $document = (string) $request->query->get('document', '');

        if ($document !== '') {
            // render a deployment specific legal/notice document shipped in the data directory
            return $this->render('about/license.html.twig', [
                'page_setup' => new PageSetup('about.title'),
                'license' => $this->aboutService->getRenderedDocument($document),
            ]);
        }

        $filename = $this->projectDirectory . '/LICENSE';

        try {
            $license = file_get_contents($filename);
        } catch (\Exception $ex) {
            $this->logException($ex);
            $license = false;
        }

        if (false === $license) {
            $license = 'Failed reading license file: ' . $filename . '. ' .
                'Check this instead: ' . Constants::GITHUB . 'blob/main/LICENSE';
        }

        return $this->render('about/license.html.twig', [
            'page_setup' => new PageSetup('about.title'),
            'license' => $license
        ]);
    }
}
