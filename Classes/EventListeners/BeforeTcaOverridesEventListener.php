<?php

namespace FamousWolf\TcaAttribute\EventListeners;

use FamousWolf\TcaAttribute\Tca\TcaRegistry;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Configuration\Event\BeforeTcaOverridesEvent;
use TYPO3\CMS\Core\Utility\ArrayUtility;

#[AsEventListener(
    identifier: 'tca-attribute/add-tca-from-attributes'
)]
class BeforeTcaOverridesEventListener
{
    public function __construct(
        private TcaRegistry $tcaRegistry
    )
    {}

    public function __invoke(BeforeTcaOverridesEvent $beforeTcaOverridesEvent): void
    {
        $tca = $beforeTcaOverridesEvent->getTca();

        $attributeTcaTableData = $this->tcaRegistry->getTcaTables();
        foreach ($attributeTcaTableData as $className => $configuration) {
            if (!isset($tca[$configuration->table])) {
                $tca[$configuration->table] = [];
            }
            ArrayUtility::mergeRecursiveWithOverrule($tca[$configuration->table], $configuration->tca);
        }

        $beforeTcaOverridesEvent->setTca($tca);
    }
}