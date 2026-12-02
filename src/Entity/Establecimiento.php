<?php

namespace App\Entity;

use App\Repository\EstablecimientoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EstablecimientoRepository::class)]
class Establecimiento
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $ubicacion = null;

    #[ORM\Column]
    private ?float $superficie = null;

    /**
     * @var Collection<int, Parcela>
     */
    #[ORM\OneToMany(targetEntity: Parcela::class, mappedBy: 'establecimiento')]
    private Collection $parcelas;

    public function __construct()
    {
        $this->parcelas = new ArrayCollection();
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

    public function getUbicacion(): ?string
    {
        return $this->ubicacion;
    }

    public function setUbicacion(string $ubicacion): static
    {
        $this->ubicacion = $ubicacion;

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

    /**
     * @return Collection<int, Parcela>
     */
    public function getParcelas(): Collection
    {
        return $this->parcelas;
    }

    public function addParcela(Parcela $parcela): static
    {
        if (!$this->parcelas->contains($parcela)) {
            $this->parcelas->add($parcela);
            $parcela->setEstablecimiento($this);
        }

        return $this;
    }

    public function removeParcela(Parcela $parcela): static
    {
        if ($this->parcelas->removeElement($parcela)) {
            // set the owning side to null (unless already changed)
            if ($parcela->getEstablecimiento() === $this) {
                $parcela->setEstablecimiento(null);
            }
        }

        return $this;
    }
}
