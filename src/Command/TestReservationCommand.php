<?php

namespace App\Command;

use App\Repository\SeanceRepository;
use App\Service\DisponibiliteService;
use App\Service\ReservationService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'app:test-reservation',
    description: 'Teste la création d’une réservation temporaire.'
)]
class TestReservationCommand extends Command
{
    public function __construct(
        private SeanceRepository $seanceRepository,
        private ReservationService $reservationService,
        private DisponibiliteService $disponibiliteService
    ) {
        parent::__construct();
    }

    protected function execute(
        InputInterface $input,
        OutputInterface $output
    ): int {
        $io = new SymfonyStyle($input, $output);

        // Récupérer la séance numéro 1.
        $seance = $this->seanceRepository->find(1);

        if (!$seance) {
            $io->error('La séance numéro 1 est introuvable.');

            return Command::FAILURE;
        }

        // Afficher les places disponibles avant le test.
        $availableBefore = $this->disponibiliteService
            ->getPlacesDisponibles($seance);

        $io->section('Avant la réservation');
        $io->text('Places disponibles : ' . $availableBefore);

        // Créer une réservation temporaire de 5 places.
        try {
            $reservation = $this->reservationService
                ->creerReservationTemporaire($seance, 5);
        } catch (\Throwable $exception) {
            $io->error($exception->getMessage());

            return Command::FAILURE;
        }

        // Recalculer les disponibilités.
        $availableAfter = $this->disponibiliteService
            ->getPlacesDisponibles($seance);

        $io->section('Réservation temporaire créée');

        $io->table(
            ['Information', 'Valeur'],
            [
                ['Identifiant', $reservation->getId()],
                ['Quantité', $reservation->getQuantity()],
                ['Statut', $reservation->getStatus()],
                [
                    'Expiration',
                    $reservation->getExpiresAt()?->format('d/m/Y H:i:s')
                ],
                ['Places avant', $availableBefore],
                ['Places après', $availableAfter],
            ]
        );

        $io->success('Test de réservation terminé.');

        return Command::SUCCESS;
    }
}
