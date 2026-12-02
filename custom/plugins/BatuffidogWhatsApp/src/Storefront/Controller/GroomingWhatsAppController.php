<?php declare(strict_types=1);

namespace BatuffidogWhatsApp\Storefront\Controller;

use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Controller\StorefrontController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(defaults: ['_routeScope' => ['storefront']])]
class GroomingWhatsAppController extends StorefrontController
{
    public function __construct(
        private readonly SystemConfigService $systemConfigService
    ) {
    }

    #[Route(path: '/batuffidog/toelettatura', name: 'frontend.batuffidog.grooming.whatsapp', methods: ['GET'])]
    public function bookingPage(Request $request): Response
    {
        $salesChannelId = $request->attributes->get('sw-sales-channel-id');
        $config = $this->systemConfigService->getDomain('BatuffidogWhatsApp.config.', $salesChannelId, true);

        return $this->renderStorefront('@BatuffidogWhatsApp/storefront/page/batuffidog/grooming-whatsapp.html.twig', [
            'waEnabled' => (bool) ($config['BatuffidogWhatsApp.config.enabled'] ?? true),
            'waPhone' => preg_replace('/\D+/', '', (string) ($config['BatuffidogWhatsApp.config.phoneNumber'] ?? '393470000000')),
            'waTitle' => (string) ($config['BatuffidogWhatsApp.config.groomingLabel'] ?? 'Prenota Toelettatura su WhatsApp'),
            'waDefaultMessage' => (string) ($config['BatuffidogWhatsApp.config.defaultMessage'] ?? 'Ciao Batuffidog, vorrei prenotare una toelettatura.'),
        ]);
    }
}