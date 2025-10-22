<?php

$EM_CONF[$_EXTKEY] = [
    'title' => 'TCA Attribute',
    'description' => 'Proof of Concept extension for TCA through PHP attributes in Models',
    'version' => '1.0.0',
    'state' => 'alpha',
    'category' => 'plugin',
    'author' => 'Rudy Gnodde',
    'author_email' => 'rudy@famouswolf.com',
    'constraints' => [
        'depends' => [
            'typo3' => '13.4.0-13.4.99',
        ],
        'conflicts' => [],
        'suggests' => [
        ],
    ],
];
