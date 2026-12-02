<?php

namespace App\Entity;

use App\Repository\ParcelaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ParcelaRepository::class)]
class Parcela
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[ORM\Column]
    private ?float $superficie = null;

    #[ORM\Column(length: 150)]
    private ?string $cultivo = null;

    #[ORM\ManyToOne(inversedBy: 'parcelas')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Establecimiento $establecimiento = null;

    /**
     * @var Collection<int, Mision>
     */
    #[ORM\OneToMany(targetEntity: Mision::class, mappedBy: 'parcela')]
    private Collection $misions;

    public function __construct()
    {
        $this->misions = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->nombre;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): static
    {
        $this->nombre = $nombre;

        return $this;
    }

    public function getSuperficie(): ?float
    {
        return $this->superficie;
    }

    public function setSuperficie(float $superficie): static
    {
        $this->superficie = $superficie;

        return $this;
    }

    public function getCultivo(): ?string
    {
        return $this->cultivo;
    }

    public function setCultivo(string $cultivo): static
    {
        $this->cultivo = $cultivo;

        return $this;
    }

    public function getEstablecimiento(): ?Establecimiento
    {
        return $this->establecimiento;
    }

    public function setEstablecimiento(?Establecimiento $establecimiento): static
    {
        $this->establecimiento = $establecimiento;

        return $this;
    }

    /**
     * @return Collection<int, Mision>
     */
    public function getMisions(): Collection
    {
        return $this->misions;
    }

    public function addMision(Mision $mision): static
    {
        if (!$this->misions->contains($mision)) {
            $this->misions->add($mision);
            $mision->setParcela($this);
        }

        return $this;
    }

    public function removeMision(Mision $mision): static
    {
        if ($this->misions->removeElement($mision)) {
            // set the owning side to null (unless already changed)
            if ($mision->getParcela() === $this) {
                $mision->setParcela(null);
            }
        }

        return $this;
    }
}
