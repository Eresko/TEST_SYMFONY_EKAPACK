<?php
use App\Controller\OrderController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator $routes): void {
    $routes->add('get-orders', '')->controller([OrderController::class, 'index'])->methods(['GET']);
    $routes->add('store-orders', '')->controller([OrderController::class, 'store'])->methods(['POST']);
    $routes->add('get-order', '{id}')->controller([OrderController::class, 'show'])->methods(['GET']);
    $routes->add('update-status', '{id}/status')->controller([OrderController::class, 'updateStatus'])->methods(['PATCH']);
};