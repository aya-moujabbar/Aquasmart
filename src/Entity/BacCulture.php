<?php

namespace App\Entity;

use App\Repository\BacCultureRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BacCultureRepository::class)]
class BacCulture
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $identifiant = null;

    #[ORM\Column(length: 255)]
    private ?string $varietePlante = null;

    #[ORM\Column(length: 255)]
    private ?string $stadeCroissance = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTime $dateSemis = null;

    #[ORM\ManyToOne(inversedBy: 'bacCultures')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Bassin $bassin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getIdentifiant(): ?string
    {
        return $this->identifiant;
    }

    public function setIdentifiant(string $identifiant): static
    {
        $this->identifiant = $identifiant;

        return $this;
    }

    public function getVarietePlante(): ?string
    {
        return $this->varietePlante;
    }

    public function setVarietePlante(string $varietePlante): static
    {
        $this->varietePlante = $varietePlante;

        return $this;
    }

    public function getStadeCroissance(): ?string
    {
        return $this->stadeCroissance;
    }

    public function setStadeCroissance(string $stadeCroissance): static
    {
        $this->stadeCroissance = $stadeCroissance;

        return $this;
    }

    public function getDateSemis(): ?\DateTime
    {
        return $this->dateSemis;
    }

    public function setDateSemis(\DateTime $dateSemis): static
    {
        $this->dateSemis = $dateSemis;

        return $this;
    }

    public function getBassin(): ?Bassin
    {
        return $this->bassin;
    }

    public function setBassin(?Bassin $bassin): static
    {
        $this->bassin = $bassin;

        return $this;
    }
}
