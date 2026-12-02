<?php declare(strict_types=1);

use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

use function Symfony\Component\DependencyInjection\Loader\Configurator\service;

return static function (ContainerConfigurator $containerConfigurator): void {
    $services = $containerConfigurator->services();

    $services->set(\BatuffidogTimeSlot\Command\ExampleCommand::class)
        ->tag('console.command');

    $services->set(\BatuffidogTimeSlot\ScheduledTask\ExampleTask::class)
        ->tag('shopware.scheduled.task');
    $services->set(\BatuffidogTimeSlot\ScheduledTask\ExampleTaskHandler::class)
        ->args([
            service('scheduled_task.repository'),
            service('logger'),
        ])
        ->tag('messenger.message_handler');

    $services->set(\BatuffidogTimeSlot\Subscriber\MySubscriber::class)
        ->tag('kernel.event_subscriber');

    $services->set(\BatuffidogTimeSlot\Storefront\Controller\ExampleController::class)
        ->public()
        ->call('setContainer', [service('service_container')]);

    $services->set(\BatuffidogTimeSlot\Core\Content\Example\SalesChannel\ExampleRoute::class)
        ->public()
        ->args([
            service('product.repository'),
        ]);
};
