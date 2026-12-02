<?php declare(strict_types=1);

use BatuffidogWhatsApp\Storefront\Controller\GroomingWhatsAppController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator ): void {
    ->import(GroomingWhatsAppController::class, 'attribute');
};
