<?php

namespace App\DataFixtures;

use App\Entity\Film;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $films = [
            [
                'title' => 'Inception',
                'synopsis' => 'Un voleur spécialisé dans l extraction de secrets entre dans les rêves.',
                'duration' => 148,
                'releaseDate' => '2010-07-21',
                'genre' => 'Science-fiction',
                'poster' => null,
            ],
            [
                'title' => 'Interstellar',
                'synopsis' => 'Un groupe d explorateurs voyage au-delà de notre galaxie pour trouver une nouvelle planète habitable.',
                'duration' => 169,
                'releaseDate' => '2014-11-05',
                'genre' => 'Science-fiction',
                'poster' => null,
            ],
            [
                'title' => 'Le Fabuleux Destin d Amélie Poulain',
                'synopsis' => 'Amélie décide de changer la vie des personnes qui l entourent.',
                'duration' => 122,
                'releaseDate' => '2001-04-25',
                'genre' => 'Comédie romantique',
                'poster' => null,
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
        }

        $manager->flush();
    }
}
