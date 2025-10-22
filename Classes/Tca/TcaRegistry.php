<?php

namespace FamousWolf\TcaAttribute\Tca;

use FamousWolf\TcaAttribute\Attribute\TcaTable;
use Symfony\Component\DependencyInjection\ServiceLocator;

class TcaRegistry
{
    public function __construct(
        private readonly ServiceLocator $tcaTables
    )
    {
    }

    public function getTcaTables(): array
    {
        $tcaTables = [];
        foreach ($this->tcaTables->getProvidedServices() as $service) {
            $reflectionClass = new \ReflectionClass($service);
            $attributes = $reflectionClass->getAttributes(TcaTable::class);
            $attributeReflection = $attributes[0];
            $tcaTableAttribute = $attributeReflection->newInstance();
            $tcaTables[$service] = $tcaTableAttribute;
        }

        return $tcaTables;
    }
}