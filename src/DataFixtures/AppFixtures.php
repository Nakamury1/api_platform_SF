<?php

namespace App\DataFixtures;

use App\Entity\Author;
use App\Entity\Genre;
use App\Entity\Book;
use App\Entity\Media;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        
        $author1 = (new Author())->setName('Suzanne collins');
        $manager->persist($author1);

        $manager->flush();
    }
}
