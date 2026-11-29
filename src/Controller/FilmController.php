<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use OpenApi\Attributes as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class FilmController extends AbstractController
{
    #[Route('/api/films', name: 'api_films_index', methods: ['GET'])]
    #[OA\Get(
        path: '/api/films',
        summary: 'Consulter le catalogue des films',
        description: 'Retourne la liste des films actifs, classés par ordre alphabétique.',
        tags: ['Films'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Liste des films actifs récupérée avec succès.',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        type: 'object',
                        properties: [
                            new OA\Property(property: 'id', type: 'integer'),
                            new OA\Property(property: 'title', type: 'string'),
                            new OA\Property(property: 'synopsis', type: 'string', nullable: true),
                            new OA\Property(property: 'duration', type: 'integer', description: 'Durée du film en minutes'),
                            new OA\Property(property: 'releaseDate', type: 'string', format: 'date', nullable: true),
                            new OA\Property(property: 'poster', type: 'string', nullable: true),
                            new OA\Property(property: 'genre', type: 'string', nullable: true)
                        ]
                    )
                )
            )
        ]
    )]
    public function index(FilmRepository $filmRepository): JsonResponse
    {
        $films = $filmRepository->findBy(
            ['isActive' => true],
            ['title' => 'ASC']
        );

        $data = [];

        foreach ($films as $film) {
            $data[] = [
                'id' => $film->getId(),
                'title' => $film->getTitle(),
                'synopsis' => $film->getSynopsis(),
                'duration' => $film->getDuration(),
                'releaseDate' => $film->getReleaseDate()?->format('Y-m-d'),
                'poster' => $film->getPoster(),
                'genre' => $film->getGenre(),
            ];
        }

        return $this->json($data);
    }
}