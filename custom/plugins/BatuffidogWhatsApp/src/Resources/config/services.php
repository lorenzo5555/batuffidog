<?php declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(\BatuffidogWhatsApp\Command\ExampleCommand::class)
        ->tag('console.command');

    $services->set(\BatuffidogWhatsApp\ScheduledTask\ExampleTask::class)
        ->tag('shopware.scheduled.task');
    $services->set(\BatuffidogWhatsApp\ScheduledTask\ExampleTaskHandler::class)
        ->args([
            service('scheduled_task.repository'),
            service('logger'),
        ])
        ->tag('messenger.message_handler');

    $services->set(\BatuffidogWhatsApp\Subscriber\MySubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(\BatuffidogWhatsApp\Storefront\Controller\ExampleController::class)
        ->public()
        ->call('setContainer', [service('service_container')]);

    $services->set(\BatuffidogWhatsApp\Core\Content\Example\SalesChannel\ExampleRoute::class)
        ->public()
        ->args([
            service('product.repository'),
        ]);
};
