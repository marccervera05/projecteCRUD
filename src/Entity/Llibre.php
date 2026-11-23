<?php

namespace App\Entity;

use App\Repository\LlibreRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: LlibreRepository::class)]
class Llibre
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Assert\NotBlank(message: 'El títol és obligatori')]
    #[Assert\Length(max: 150, maxMessage: 'El títol no pot passar de {{ limit }} caràcters')]
    private ?string $titol = null;

    #[ORM\Column(length: 100)]
    #[Assert\NotBlank(message: "L'autor és obligatori")]
    #[Assert\Length(min: 2, max: 100, minMessage: "L'autor ha de tenir mínim {{ limit }} caràcters", maxMessage: "L'autor no pot passar de {{ limit }} caràcters")]
    private ?string $autor = null;

    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 1000, max: 2100, notInRangeMessage: "L'any ha d'estar entre {{ min }} i {{ max }}")]
    private ?int $anyPublicacio = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Assert\Length(max: 50, maxMessage: 'El gènere no pot passar de {{ limit }} caràcters')]
    private ?string $genere = null;

    // Per defecte, un llibre nou està disponible
    #[ORM\Column]
    private ?bool $disponible = true;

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
