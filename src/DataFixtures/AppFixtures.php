<?php

namespace App\DataFixtures;

use App\Entity\Film;
use App\Entity\Salle;
use App\Entity\Seance;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Création des salles du cinéma
        $sallesData = [
            'Salle 1' => 150,
            'Salle 2' => 100,
            'Salle 3' => 80,
        ];

        $salles = [];

        foreach ($sallesData as $name => $capacity) {
            $salle = new Salle();
            $salle->setName($name);
            $salle->setCapacity($capacity);

            $manager->persist($salle);

            $salles[$name] = $salle;
        }

        // Catalogue des films et programmation des séances
        $films = [
            [
                'title' => 'Inception',
                'synopsis' => 'Un voleur spécialisé dans l’extraction de secrets entre dans les rêves.',
                'duration' => 148,
                'releaseDate' => '2010-07-21',
                'genre' => 'Science-fiction',
                'poster' => 'https://image.tmdb.org/t/p/w500/oYuLEt3zVCKq57qu2F8dT7NIa6f.jpg',
                'seances' => [
                    ['date' => '2026-11-30 14:00:00', 'room' => 'Salle 1'],
                    ['date' => '2026-11-30 18:00:00', 'room' => 'Salle 2'],
                    ['date' => '2026-12-01 20:30:00', 'room' => 'Salle 1'],
                ],
            ],
            [
                'title' => 'Interstellar',
                'synopsis' => 'Un groupe d’explorateurs voyage au-delà de notre galaxie pour trouver une nouvelle planète habitable.',
                'duration' => 169,
                'releaseDate' => '2014-11-05',
                'genre' => 'Science-fiction',
                'poster' => 'https://image.tmdb.org/t/p/w500/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
                'seances' => [
                    ['date' => '2026-11-30 13:30:00', 'room' => 'Salle 3'],
                    ['date' => '2026-11-30 17:00:00', 'room' => 'Salle 1'],
                    ['date' => '2026-12-01 20:30:00', 'room' => 'Salle 2'],
                ],
            ],
            [
                'title' => 'Le Fabuleux Destin d’Amélie Poulain',
                'synopsis' => 'Amélie décide de changer la vie des personnes qui l’entourent.',
                'duration' => 122,
                'releaseDate' => '2001-04-25',
                'genre' => 'Comédie romantique',
                'poster' => 'https://image.tmdb.org/t/p/w500/oTKduWL2tpIKEmkAqF4mFEAWAsv.jpg',
                'seances' => [
                    ['date' => '2026-11-30 14:00:00', 'room' => 'Salle 2'],
                    ['date' => '2026-12-01 16:30:00', 'room' => 'Salle 3'],
                    ['date' => '2026-12-01 19:00:00', 'room' => 'Salle 1'],
                ],
            ],
        ];

        foreach ($films as $filmData) {
            $film = new Film();

            $film->setTitle($filmData['title']);
            $film->setSynopsis($filmData['synopsis']);
            $film->setDuration($filmData['duration']);
            $film->setReleaseDate(
                new \DateTimeImmutable($filmData['releaseDate'])
            );
            $film->setGenre($filmData['genre']);
            $film->setPoster($filmData['poster']);
            $film->setIsActive(true);

            $manager->persist($film);

            foreach ($filmData['seances'] as $seanceData) {
                $seance = new Seance();

                $seance->setStartAt(
                    new \DateTimeImmutable($seanceData['date'])
                );

                $seance->setFilm($film);
                $seance->setSalle($salles[$seanceData['room']]);

                $manager->persist($seance);
            }
        }

        $manager->flush();
    }
}
