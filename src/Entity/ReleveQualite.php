<?php

namespace App\Entity;

use App\Repository\ReleveQualiteRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ReleveQualiteRepository::class)]
class ReleveQualite
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?float $ph = null;

    #[ORM\Column]
    private ?float $nitratesMgL = null;

    #[ORM\Column]
    private ?float $nitritesMgL = null;

    #[ORM\Column]
    private ?float $temperature = null;

    #[ORM\Column]
    private ?\DateTime $date = null;

    #[ORM\ManyToOne(inversedBy: 'releveQualites')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Bassin $bassin = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPh(): ?float
    {
        return $this->ph;
    }

    public function setPh(float $ph): static
    {
        $this->ph = $ph;

        return $this;
    }

    public function getNitratesMgL(): ?float
    {
        return $this->nitratesMgL;
    }

    public function setNitratesMgL(float $nitratesMgL): static
    {
        $this->nitratesMgL = $nitratesMgL;

        return $this;
    }

    public function getNitritesMgL(): ?float
    {
        return $this->nitritesMgL;
    }

    public function setNitritesMgL(float $nitritesMgL): static
    {
        $this->nitritesMgL = $nitritesMgL;

        return $this;
    }

    public function getTemperature(): ?float
    {
        return $this->temperature;
    }

    public function setTemperature(float $temperature): static
    {
        $this->temperature = $temperature;

        return $this;
    }

    public function getDate(): ?\DateTime
    {
        return $this->date;
    }

    public function setDate(\DateTime $date): static
    {
        $this->date = $date;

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
