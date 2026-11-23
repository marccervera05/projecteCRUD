<?php

namespace App\DataFixtures;

use App\Entity\Llibre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $generes = ['Novel·la', 'Poesia', 'Teatre', 'Assaig'];

        for ($i = 1; $i <= 8; $i++) {
            $llibre = (new Llibre())
                ->setTitol("Llibre $i")
                ->setAutor("Persona$i")
                ->setAnyPublicacio(1990 + $i * 3)
                ->setGenere($generes[$i % 4])
                ->setDisponible($i % 3 !== 0); // 1 de cada 3 prestat
            $manager->persist($llibre);
        }

        $manager->flush();
    }
}
