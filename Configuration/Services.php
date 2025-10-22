<?php

declare(strict_types=1);

namespace FamousWolf\TcaAttribute;

use FamousWolf\TcaAttribute\Attribute\TcaTable;
use Symfony\Component\DependencyInjection\ChildDefinition;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $container, ContainerBuilder $containerBuilder) {
    $containerBuilder->registerAttributeForAutoconfiguration(
        TcaTable::class,
        static function (ChildDefinition $definition, TcaTable $attribute): void {
            $definition->addTag(TcaTable::TAG_NAME);
        }
    );
};
