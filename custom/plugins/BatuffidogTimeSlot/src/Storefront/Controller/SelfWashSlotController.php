<?php declare(strict_types=1);

namespace BatuffidogTimeSlot\Storefront\Controller;

use Shopware\Core\System\SystemConfig\SystemConfigService;
use Shopware\Storefront\Controller\StorefrontController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route(defaults: ['_routeScope' => ['storefront']])]
class SelfWashSlotController extends StorefrontController
{
    public function __construct(
        private readonly SystemConfigService $systemConfigService
    ) {
    }

    #[Route(path: '/batuffidog/self-wash', name: 'frontend.batuffidog.selfwash.slots', methods: ['GET'])]
    public function slotPanel(Request $request): Response
    {
        $salesChannelId = $request->attributes->get('sw-sales-channel-id');
        $config = $this->systemConfigService->getDomain('BatuffidogTimeSlot.config.', $salesChannelId, true);

        $enabled = (bool) ($config['BatuffidogTimeSlot.config.enabled'] ?? true);
        $openingHour = max(0, min(23, (int) ($config['BatuffidogTimeSlot.config.openingHour'] ?? 8)));
        $closingHour = max($openingHour + 1, min(24, (int) ($config['BatuffidogTimeSlot.config.closingHour'] ?? 20)));
        $slotMinutes = max(15, min(180, (int) ($config['BatuffidogTimeSlot.config.slotMinutes'] ?? 30)));
        $daysAhead = max(1, min(30, (int) ($config['BatuffidogTimeSlot.config.daysAhead'] ?? 7)));
        $stationsCount = max(1, min(20, (int) ($config['BatuffidogTimeSlot.config.stationsCount'] ?? 2)));

        `$dates = [];
        $now = new \DateTimeImmutable('today');
        for (`$i = 0; `$i < `$daysAhead; `$i++) {
            $d = $now->modify('+' . $i . ' days');
            `$dates[] = [
                'iso' => $d->format('Y-m-d'),
                'label' => $d->format('d/m/Y'),
            ];
        }

        `$times = [];
        `$startMinutes = `$openingHour * 60;
        `$endMinutes = `$closingHour * 60;
        for (`$m = `$startMinutes; `$m + `$slotMinutes <= `$endMinutes; `$m += `$slotMinutes) {
            `$h1 = intdiv(`$m, 60);
            `$min1 = `$m % 60;
            `$endM = `$m + `$slotMinutes;
            `$h2 = intdiv(`$endM, 60);
            `$min2 = `$endM % 60;
            $times[] = sprintf('%02d:%02d - %02d:%02d', $h1, $min1, $h2, $min2);
        }

        return $this->renderStorefront('@BatuffidogTimeSlot/storefront/page/batuffidog/self-wash-slots.html.twig', [
            'slotEnabled' => $enabled,
            'dates' => $dates,
            'times' => $times,
            'stationsCount' => $stationsCount,
        ]);
    }
}
