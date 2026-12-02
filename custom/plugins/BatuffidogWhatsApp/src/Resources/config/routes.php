<?php declare(strict_types=1);

use BatuffidogWhatsApp\Storefront\Controller\GroomingWhatsAppController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator $routes): void {
$routes->import(GroomingWhatsAppController::class, 'attribute');
};