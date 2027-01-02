<?php

/*
 *
 *                      _
 *   _ __ ___   ___  __| | ___ ___  _ __ ___       _   _  __ _
 *  | '_ ` _ \ / _ \/ _` |/ __/ _ \| '__/ _ \_____| | | |/ _` |
 *  | | | | | |  __/ (_| | (_| (_) | | |  __/_____| |_| | (_| |
 *  |_| |_| |_|\___|\__,_|\___\___/|_|  \___|      \__,_|\__,_|
 *
 * This program is free software: you can redistribute and/or modify
 * it under the terms of the CSSM Unlimited License v2.0.
 *
 * This license permits unlimited use, modification, and distribution
 * for any purpose while maintaining authorship attribution.
 *
 * The software is provided "as is" without warranty of any kind.
 *
 * @author MedCore Ukraine
 * @link https://medcore.pp.ua/
 *
 *
 */

namespace App\Command;

use MedCore\Core\Domain\Dashboard\KpiCalculatorService;
use MedCore\Core\Infrastructure\Lock\LockAcquisitionException;
use MedCore\Core\Message\CalculateKpis;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class CalculateKpisCommand extends Command
{
    protected static $defaultName = 'kpis:calculate';

    private KpiCalculatorService $kpiCalculatorService;
    private ?MessageBusInterface $messageBus;

    public function __construct(
        KpiCalculatorService $kpiCalculatorService,
        ?MessageBusInterface $messageBus = null
    ) {
        parent::__construct();
        $this->kpiCalculatorService = $kpiCalculatorService;
        $this->messageBus = $messageBus;
    }

    protected function configure() : void
    {
        $this
            ->setName('kpis:calculate')
            ->setDescription('Calculate and store KPIs for the clinic management platform')
            ->addArgument('date', InputArgument::OPTIONAL, 'Date for KPI calculation (YYYY-MM-DD), defaults to today')
            ->addOption('async', null, InputOption::VALUE_NONE, 'Queue KPI calculation via the message bus');
    }

    protected function execute(InputInterface $input, OutputInterface $output) : int
    {
        $dateArg = $input->getArgument('date');

        if ($input->getOption('async') && null !== $this->messageBus) {
            $this->messageBus->dispatch(new CalculateKpis($dateArg));
            $output->writeln("Queued KPI calculation for date: " . ($dateArg ?: 'today'));

            return Command::SUCCESS;
        }

        $output->writeln("Running KPI calculation for date: " . ($dateArg ?: 'today'));

        try {
            $this->kpiCalculatorService->calculateAndStoreAll($dateArg);
        } catch (LockAcquisitionException $e) {
            $output->writeln("KPI calculation is already in progress for date: " . ($dateArg ?: 'today'));

            return Command::FAILURE;
        }

        $output->writeln("Done.");
        $output->writeln("KPI calculations completed.");

        return Command::SUCCESS;
    }
}
