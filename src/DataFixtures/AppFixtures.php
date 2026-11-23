<?php

namespace App\DataFixtures;

use App\Entity\Llibre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // [títol, autor, any, gènere, disponible]
        $llibres = [
            ['Mecanoscrit del segon origen', 'Manuel de Pedrolo', 1974, 'Ciència-ficció', true],
            ['La plaça del Diamant', 'Mercè Rodoreda', 1962, 'Novel·la', true],
            ['Solitud', 'Víctor Català', 1905, 'Novel·la', false],
            ['Jo confesso', 'Jaume Cabré', 2011, 'Novel·la', true],
            ['Terra baixa', 'Àngel Guimerà', 1897, 'Teatre', false],
            ['Incerta glòria', 'Joan Sales', 1956, 'Novel·la', true],
            ['Canigó', 'Jacint Verdaguer', 1886, 'Poesia', true],
            ['Pa negre', 'Emili Teixidor', 2003, 'Novel·la', false],
        ];

        foreach ($llibres as [$titol, $autor, $any, $genere, $disponible]) {
            $llibre = (new Llibre())
                ->setTitol($titol)
                ->setAutor($autor)
                ->setAnyPublicacio($any)
                ->setGenere($genere)
                ->setDisponible($disponible);
            $manager->persist($llibre);
        }

        $manager->flush();
    }
}
