<?php

namespace App\Controller;

use App\Repository\FilmRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class FilmController extends AbstractController
{
    #[Route('/api/films', name: 'api_films_index', methods: ['GET'])]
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
