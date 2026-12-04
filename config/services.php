<?php

declare(strict_types=1);

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Siganushka\UserBundle\Controller\UserController;
use Siganushka\UserBundle\SiganushkaUserBundle;

return static function (ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->autowire()
            ->autoconfigure()
    ;

    $ref = new \ReflectionClass(SiganushkaUserBundle::class);
    $services->load($ref->getNamespaceName().'\\', '../src/')
        ->exclude([
            '../src/Controller/',
            '../src/DependencyInjection/',
            '../src/Entity/',
            '../src/SiganushkaUserBundle.php',
        ]);

    // Controllers are registered without autoconfiguration so their #[Route]
    // attributes do not add the "routing.controller" tag. This keeps them out
    // of the "routing.controllers" loader: routes remain opt-in via routes.php.
    // The "container.service_subscriber" tag replaces what autoconfiguration
    // would add for AbstractController, keeping its helpers (e.g. $this->json()).
    $services->set(UserController::class)
        ->autowire()
        ->autoconfigure(false)
        ->tag('controller.service_arguments')
        ->tag('container.service_subscriber')
    ;
};
