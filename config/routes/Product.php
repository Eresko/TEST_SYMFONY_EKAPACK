<?php
use App\Controller\ProductController;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

return function (RoutingConfigurator $routes): void {
    $routes->add('get-product', '')->controller([ProductController::class, 'index'])->methods(['GET']);
};