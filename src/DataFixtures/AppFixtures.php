<?php

namespace App\DataFixtures;

use DateTime;
use Faker\Factory;
use App\Entity\User;
use App\Entity\Movie;
use App\Entity\Category;
use App\Entity\Director;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        //users
        $users = [];
        for ($i = 0; $i < 10; $i++) {
            $user = new User();
            $user->setNameUser($faker->lastname())
                ->setFirstnameUser($faker->firstName())
                ->setEmailUser($faker->email())
                ->setPasswordUser($faker->password(50, 100))
                ->setCreatedAt(new \DateTimeImmutable());

            $manager->persist($user);
            array_push($users, $user);
        };

        //categories
        $categories = [];
        for ($i = 0; $i < 10; $i++) {
            $cat = new Category();
            $cat->setNameCategory($faker->words(4, true));

            $manager->persist($cat);
            array_push($categories, $cat);
        };

        //director
        $directors = [];
        for ($i = 0; $i < 10; $i++) {
            $dir = new Director();
            $dir->setNameDirector($faker->lastName())
                ->setFirstnameDirector($faker->firstName())
                ->setDayOfBirth($faker->dateTimeBetween('-50 years', '-20 years'))
                ->setCountryDirector($faker->country())
            ;

            $manager->persist($dir);
            array_push($directors, $dir);
        };

        //movies
        $movies = [];
        for ($i = 0; $i < 100; $i++) {
            $movie = new Movie();
            $movie->setTitleMovie($faker->words(4, true))
                ->setSynopsisMovie($faker->sentences(10, true))
                ->setImageCover('https://placehold.co/600x400/png')
                ->setCreatedAt(new \DateTimeImmutable())
                ->setUser($users[rand(0, sizeof($users) - 1)])
                ->addCategory($categories[rand(0, sizeof($categories) - 1)])
                ->addDirector($directors[rand(0, sizeof($directors) - 1)])
            ;

            $manager->persist($movie);
            array_push($movies, $movie);
        };


        $manager->flush();
    }
}
