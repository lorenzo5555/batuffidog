<?php declare(strict_types=1);

use BatuffidogTimeSlot\Storefront\Controller\SelfWashSlotController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator ): void {
    ->import(SelfWashSlotController::class, 'attribute');
};
