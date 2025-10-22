<?php

declare(strict_types=1);

namespace FamousWolf\TcaAttribute\Attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
class TcaTable
{
    public const TAG_NAME = 'tx_tcaattribute.table';

    public function __construct(
        public string $table, // Unfortunately DataMapper can't be used during TCA loading because it relies on the Caching Framework which isn't available during the TCA boot face, so we need to add the table to the attribute
        public array $tca
    ) {}
}
