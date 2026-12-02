<?php

namespace App\Entity;

use App\Repository\DronRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DronRepository::class)]
class Dron
{
    public const ESTADOS = ['DISPONIBLE', 'EN_MISION', 'EN_MANTENIMIENTO', 'FUERA_DE_SERVICIO'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100, unique: true)]
    private ?string $matricula = null;

    #[ORM\Column(length: 150)]
    private ?string $modelo = null;

    #[ORM\Column(length: 50)]
    private ?string $estado = null;

    #[ORM\Column]
    private ?float $capacidadCarga = null;

    /**
     * @var Collection<int, Mision>
     */
    #[ORM\OneToMany(targetEntity: Mision::class, mappedBy: 'dron')]
    private Collection $misions;

    /**
     * @var Collection<int, Mantenimiento>
     */
    #[ORM\OneToMany(targetEntity: Mantenimiento::class, mappedBy: 'dron')]
    private Collection $mantenimientos;

    /**
     * @var Collection<int, Archivo>
     */
    #[ORM\OneToMany(targetEntity: Archivo::class, mappedBy: 'dron')]
    private Collection $archivos;

    public function __construct()
    {
        $this->misions = new ArrayCollection();
        $this->mantenimientos = new ArrayCollection();
        $this->archivos = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->matricula;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatricula(): ?string
    {
        return $this->matricula;
    }

    public function setMatricula(string $matricula): static
    {
        $this->matricula = $matricula;

        return $this;
    }

    public function getModelo(): ?string
    {
        return $this->modelo;
    }

    public function setModelo(string $modelo): static
    {
        $this->modelo = $modelo;

        return $this;
    }

    public function getEstado(): ?string
    {
        return $this->estado;
    }

    public function setEstado(string $estado): static
    {
        $this->estado = $estado;

        return $this;
    }

    public function getCapacidadCarga(): ?float
    {
        return $this->capacidadCarga;
    }

    public function setCapacidadCarga(float $capacidadCarga): static
    {
        $this->capacidadCarga = $capacidadCarga;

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
            $mision->setDron($this);
        }

        return $this;
    }

    public function removeMision(Mision $mision): static
    {
        if ($this->misions->removeElement($mision)) {
            // set the owning side to null (unless already changed)
            if ($mision->getDron() === $this) {
                $mision->setDron(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Mantenimiento>
     */
    public function getMantenimientos(): Collection
    {
        return $this->mantenimientos;
    }

    public function addMantenimiento(Mantenimiento $mantenimiento): static
    {
        if (!$this->mantenimientos->contains($mantenimiento)) {
            $this->mantenimientos->add($mantenimiento);
            $mantenimiento->setDron($this);
        }

        return $this;
    }

    public function removeMantenimiento(Mantenimiento $mantenimiento): static
    {
        if ($this->mantenimientos->removeElement($mantenimiento)) {
            // set the owning side to null (unless already changed)
            if ($mantenimiento->getDron() === $this) {
                $mantenimiento->setDron(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Archivo>
     */
    public function getArchivos(): Collection
    {
        return $this->archivos;
    }

    public function addArchivo(Archivo $archivo): static
    {
        if (!$this->archivos->contains($archivo)) {
            $this->archivos->add($archivo);
            $archivo->setDron($this);
        }

        return $this;
    }

    public function removeArchivo(Archivo $archivo): static
    {
        if ($this->archivos->removeElement($archivo)) {
            // set the owning side to null (unless already changed)
            if ($archivo->getDron() === $this) {
                $archivo->setDron(null);
            }
        }

        return $this;
    }
}
