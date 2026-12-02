<?php

namespace App\Entity;

use App\Repository\InsumoRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InsumoRepository::class)]
class Insumo
{
    public const TIPOS = ['FERTILIZANTE_FOLIAR', 'BIOESTIMULANTE', 'FITOSANITARIO'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $nombre = null;

    #[ORM\Column(length: 50)]
    private ?string $tipo = null;

    #[ORM\Column(length: 50)]
    private ?string $unidad = null;

    #[ORM\Column]
    private ?float $stock = null;

    /**
     * @var Collection<int, Mision>
     */
    #[ORM\OneToMany(targetEntity: Mision::class, mappedBy: 'insumo')]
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

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function setTipo(string $tipo): static
    {
        $this->tipo = $tipo;

        return $this;
    }

    public function getUnidad(): ?string
    {
        return $this->unidad;
    }

    public function setUnidad(string $unidad): static
    {
        $this->unidad = $unidad;

        return $this;
    }

    public function getStock(): ?float
    {
        return $this->stock;
    }

    public function setStock(float $stock): static
    {
        $this->stock = $stock;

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
            $mision->setInsumo($this);
        }

        return $this;
    }

    public function removeMision(Mision $mision): static
    {
        if ($this->misions->removeElement($mision)) {
            // set the owning side to null (unless already changed)
            if ($mision->getInsumo() === $this) {
                $mision->setInsumo(null);
            }
        }

        return $this;
    }
}
