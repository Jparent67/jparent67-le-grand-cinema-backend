<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use App\Repository\SeanceRepository;
use App\Service\DisponibiliteService;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class SeanceController extends AbstractController
{
    #[Route(
        '/api/films/{id}/seances',
        name: 'api_films_seances',
        methods: ['GET'],
        requirements: ['id' => '\d+']
    )]
    #[OA\Get(
        path: '/api/films/{id}/seances',
        summary: 'Consulter les séances et leurs disponibilités',
        description: 'Retourne les séances d’un film actif avec les places disponibles.',
        tags: ['Séances'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                description: 'Identifiant du film',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liste des séances récupérée avec succès.',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'startAt', type: 'string', format: 'date-time'),
                            new OA\Property(property: 'room', type: 'string'),
                            new OA\Property(property: 'filmId', type: 'integer'),
                            new OA\Property(property: 'capacity', type: 'integer'),
                            new OA\Property(property: 'reserved', type: 'integer'),
                            new OA\Property(property: 'available', type: 'integer')
                        ]
                    )
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Film introuvable ou inactif.'
            )
        ]
    )]
    public function index(
        int $id,
        FilmRepository $filmRepository,
        SeanceRepository $seanceRepository,
        DisponibiliteService $disponibiliteService
    ): JsonResponse {
        $film = $filmRepository->find($id);

        if (!$film || !$film->isActive()) {
            return $this->json(
                ['message' => 'Film introuvable.'],
                JsonResponse::HTTP_NOT_FOUND
            );
        }

        $seances = $seanceRepository->findBy(
            ['film' => $film],
            ['startAt' => 'ASC']
        );

        $data = [];

        foreach ($seances as $seance) {
            $date = $seance->getStartAt();

            // Interpréter la date MySQL comme un horaire local français.
            $localDate = new \DateTimeImmutable(
                $date->format('Y-m-d H:i:s'),
                new \DateTimeZone('Europe/Paris')
            );

            $capacity = $seance->getSalle()->getCapacity();
            $available = $disponibiliteService->getPlacesDisponibles($seance);
            $reserved = $capacity - $available;

            $data[] = [
                'id' => $seance->getId(),
                'startAt' => $localDate->format(DATE_ATOM),
                'room' => $seance->getSalle()->getName(),
                'filmId' => $film->getId(),
                'capacity' => $capacity,
                'reserved' => $reserved,
                'available' => $available,
            ];
        }

        return $this->json($data);
    }
}