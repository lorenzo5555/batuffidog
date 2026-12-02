<?php declare(strict_types=1);

use BatuffidogTimeSlot\Storefront\Controller\SelfWashSlotController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator $routes): void {
    $routes->import(SelfWashSlotController::class, 'attribute');
};
