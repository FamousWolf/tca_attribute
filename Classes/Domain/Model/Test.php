<?php

namespace FamousWolf\TcaAttribute\Domain\Model;

use FamousWolf\TcaAttribute\Attribute\TcaTable;

#[TcaTable(
    table: 'tx_tcaattribute_domain_model_test',
    tca: [
        'ctrl' => [
            'title' => 'Test',
            'label' => 'name',
            'searchFields' => 'name',
            'iconfile' => 'EXT:tca_attribute/Resources/Public/Icons/test.svg',
        ],
        'columns' => [
            'name' => [
                'label' => 'Name',
                'config' => [
                    'type' => 'input',
                    'eval' => 'trim',
                ],
            ],
        ],
        'types' => [
            1 => [
                'showitem' => '--div--;General, name,',
            ],
        ],
    ]
)]
class Test
{
    protected string $name;

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }
}