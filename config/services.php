<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use App\Infrastructure\Helper\SerializerFactory;
use JMS\Serializer\Serializer;
use JMS\Serializer\SerializerBuilder;
use Symfony\Component\PasswordHasher\Hasher\NativePasswordHasher;
use Symfony\Component\PasswordHasher\PasswordHasherInterface;

return function(ContainerConfigurator $container): void {
    $services = $container->services()
        ->defaults()
            ->autowire()      // Automatically injects dependencies in your services.
            ->autoconfigure() // Automatically registers your services as commands, event subscribers, etc.
    ;

    $services->load('App\\', '../src/');


    $container->parameters()
        ->set('algorithm',PASSWORD_BCRYPT)
        ->set('password_hasher_cost',6);

    $services->set(PasswordHasherInterface::class,NativePasswordHasher::class)
        ->args([null,null,"%password_hasher_cost%","%algorithm%"]);

    // inject instance by builder factory
    $services
        ->set(Serializer::class)
        ->factory([SerializerFactory::class,'create']);
};
