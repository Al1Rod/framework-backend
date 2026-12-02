<?php

namespace App\EventListener;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

// Lit la langue dans l'URL avant le routage, pour que les pages d'erreur (404...) soient aussi traduites
#[AsEventListener(event: KernelEvents::REQUEST, priority: 100)]
final class LocaleListener
{
    public function __construct(
        #[Autowire('%kernel.enabled_locales%')] private readonly array $locales,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        $request = $event->getRequest();
        $segment = explode('/', trim($request->getPathInfo(), '/'))[0];

        if (in_array($segment, $this->locales, true)) {
            $request->setLocale($segment);
        }
    }
}
