<?php

namespace App\Entity;

use App\Repository\BassinRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BassinRepository::class)]
class Bassin
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $especePoisson = null;

    #[ORM\Column]
    private ?int $nombre = null;

    #[ORM\Column]
    private ?float $poidsMoyen = null;

    #[ORM\Column]
    private ?float $volumeEau = null;

    /**
     * @var Collection<int, BacCulture>
     */
    #[ORM\OneToMany(targetEntity: BacCulture::class, mappedBy: 'bassin')]
    private Collection $bacCultures;

    /**
     * @var Collection<int, ReleveQualite>
     */
    #[ORM\OneToMany(targetEntity: ReleveQualite::class, mappedBy: 'bassin')]
    private Collection $releveQualites;

    /**
     * @var Collection<int, Tache>
     */
    #[ORM\OneToMany(targetEntity: Tache::class, mappedBy: 'bassin')]
    private Collection $taches;

    public function __construct()
    {
        $this->bacCultures = new ArrayCollection();
        $this->releveQualites = new ArrayCollection();
        $this->taches = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getEspecePoisson(): ?string
    {
        return $this->especePoisson;
    }

    public function setEspecePoisson(string $especePoisson): static
    {
        $this->especePoisson = $especePoisson;

        return $this;
    }

    public function getNombre(): ?int
    {
        return $this->nombre;
    }

    public function setNombre(int $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getPoidsMoyen(): ?float
    {
        return $this->poidsMoyen;
    }

    public function setPoidsMoyen(float $poidsMoyen): static
    {
        $this->poidsMoyen = $poidsMoyen;

        return $this;
    }

    public function getVolumeEau(): ?float
    {
        return $this->volumeEau;
    }

    public function setVolumeEau(float $volumeEau): static
    {
        $this->volumeEau = $volumeEau;

        return $this;
    }

    /**
     * @return Collection<int, BacCulture>
     */
    public function getBacCultures(): Collection
    {
        return $this->bacCultures;
    }

    public function addBacCulture(BacCulture $bacCulture): static
    {
        if (!$this->bacCultures->contains($bacCulture)) {
            $this->bacCultures->add($bacCulture);
            $bacCulture->setBassin($this);
        }

        return $this;
    }

    public function removeBacCulture(BacCulture $bacCulture): static
    {
        if ($this->bacCultures->removeElement($bacCulture)) {
            // set the owning side to null (unless already changed)
            if ($bacCulture->getBassin() === $this) {
                $bacCulture->setBassin(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, ReleveQualite>
     */
    public function getReleveQualites(): Collection
    {
        return $this->releveQualites;
    }

    public function addReleveQualite(ReleveQualite $releveQualite): static
    {
        if (!$this->releveQualites->contains($releveQualite)) {
            $this->releveQualites->add($releveQualite);
            $releveQualite->setBassin($this);
        }

        return $this;
    }

    public function removeReleveQualite(ReleveQualite $releveQualite): static
    {
        if ($this->releveQualites->removeElement($releveQualite)) {
            // set the owning side to null (unless already changed)
            if ($releveQualite->getBassin() === $this) {
                $releveQualite->setBassin(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Tache>
     */
    public function getTaches(): Collection
    {
        return $this->taches;
    }

    public function addTach(Tache $tach): static
    {
        if (!$this->taches->contains($tach)) {
            $this->taches->add($tach);
            $tach->setBassin($this);
        }

        return $this;
    }

    public function removeTach(Tache $tach): static
    {
        if ($this->taches->removeElement($tach)) {
            // set the owning side to null (unless already changed)
            if ($tach->getBassin() === $this) {
                $tach->setBassin(null);
            }
        }

        return $this;
    }
}
