<?php

namespace App\Entity;

use App\Repository\LlibreRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LlibreRepository::class)]
class Llibre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $titol = null;

    #[ORM\Column(length: 100)]
    private ?string $autor = null;

    #[ORM\Column(nullable: true)]
    private ?int $anyPublicacio = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $genere = null;

    #[ORM\Column]
    private ?bool $disponible = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitol(): ?string
    {
        return $this->titol;
    }

    public function setTitol(string $titol): static
    {
        $this->titol = $titol;

        return $this;
    }

    public function getAutor(): ?string
    {
        return $this->autor;
    }

    public function setAutor(string $autor): static
    {
        $this->autor = $autor;

        return $this;
    }

    public function getAnyPublicacio(): ?int
    {
        return $this->anyPublicacio;
    }

    public function setAnyPublicacio(?int $anyPublicacio): static
    {
        $this->anyPublicacio = $anyPublicacio;

        return $this;
    }

    public function getGenere(): ?string
    {
        return $this->genere;
    }

    public function setGenere(?string $genere): static
    {
        $this->genere = $genere;

        return $this;
    }

    public function isDisponible(): ?bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }
}
