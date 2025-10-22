<?php

namespace FamousWolf\TcaAttribute\Command;

use FamousWolf\TcaAttribute\Tca\TcaRegistry;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'tcaattribute:test'
)]
class TestCommand extends Command
{
    public function __construct(
        private readonly TcaRegistry $tcaRegistry,
        ?string $name = null
    )
    {
        parent::__construct($name);
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        var_dump($this->tcaRegistry->getTcaTables());

        return Command::SUCCESS;
    }
}