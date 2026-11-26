<?php

namespace App\Command;

use App\Service\ReservationService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(
    name: 'app:reservations:expirer',
    description: 'Expirer les réservations de plus de 24h'
)]
class ExpirerReservationsCommand extends Command
{
    public function __construct(
        private ReservationService $reservationService
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $count = $this->reservationService->expirerReservationsEnRetard();
        $output->writeln('<info>' . $count . ' réservations expirées.</info>');

        return Command::SUCCESS;
    }
}