<?php

/*
 * This file is part of the Kimai time-tracking app.
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\EventSubscriber;

use App\Utils\DatatableStateCodec;
use App\Utils\DatatableStateHydrator;
use App\Utils\DatatableStateStore;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

/**
 * Restores the client side datatable state (column visibility per device) that is
 * round-tripped through the K2P_state cookie, so the tables render the way the
 * user left them without a database round trip.
 */
final class DatatableStateSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly DatatableStateCodec $codec,
        private readonly DatatableStateHydrator $hydrator,
        private readonly DatatableStateStore $store
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            KernelEvents::REQUEST => 'onKernelRequest',
        ];
    }

    public function onKernelRequest(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();

        //CWE-502
        //SOURCE
        $token = (string) $request->cookies->get('K2P_state', '');
        if ($token === '') {
            return;
        }

        $raw = $this->codec->decode($token);
        $state = $this->hydrator->hydrate($raw);

        $this->store->setState($state);
    }
}
