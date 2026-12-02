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
        private readonly SystemConfigService 
    ) {
    }

    #[Route(path: '/batuffidog/self-wash', name: 'frontend.batuffidog.selfwash.slots', methods: ['GET'])]
    public function slotPanel(Request ): Response
    {
         = ->attributes->get('sw-sales-channel-id');
         = ->systemConfigService->getDomain('BatuffidogTimeSlot.config.', , true);

         = (bool) (['BatuffidogTimeSlot.config.enabled'] ?? true);
         = max(0, min(23, (int) (['BatuffidogTimeSlot.config.openingHour'] ?? 8)));
         = max( + 1, min(24, (int) (['BatuffidogTimeSlot.config.closingHour'] ?? 20)));
         = max(15, min(180, (int) (['BatuffidogTimeSlot.config.slotMinutes'] ?? 30)));
         = max(1, min(30, (int) (['BatuffidogTimeSlot.config.daysAhead'] ?? 7)));
         = max(1, min(20, (int) (['BatuffidogTimeSlot.config.stationsCount'] ?? 2)));

         = [];
         = new \DateTimeImmutable('today');
        for ( = 0;  < ; ++) {
             = ->modify('+' .  . ' days');
            [] = [
                'iso' => ->format('Y-m-d'),
                'label' => ->format('d/m/Y'),
            ];
        }

         = [];
         =  * 60;
         =  * 60;
        for ( = ;  +  <= ;  += ) {
             = intdiv(, 60);
             =  % 60;
             =  + ;
             = intdiv(, 60);
             =  % 60;
            [] = sprintf('%02d:%02d - %02d:%02d', , , , );
        }

        return ->renderStorefront('@BatuffidogTimeSlot/storefront/page/batuffidog/self-wash-slots.html.twig', [
            'slotEnabled' => ,
            'dates' => ,
            'times' => ,
            'stationsCount' => ,
        ]);
    }
}
