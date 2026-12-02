<?php

namespace App\Entity;

use App\Repository\MisionRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MisionRepository::class)]
class Mision
{
    public const ESTADOS = ['PLANIFICADA', 'EN_CURSO', 'FINALIZADA', 'CANCELADA'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $fechaPlanificada = null;

    #[ORM\Column(length: 50)]
    private ?string $estado = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $observaciones = null;

    #[ORM\ManyToOne(inversedBy: 'misions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Parcela $parcela = null;

    #[ORM\ManyToOne(inversedBy: 'misions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Dron $dron = null;

    #[ORM\ManyToOne(inversedBy: 'misions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $piloto = null;

    #[ORM\ManyToOne(inversedBy: 'misions')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Insumo $insumo = null;

    /**
     * @var Collection<int, Archivo>
     */
    #[ORM\OneToMany(targetEntity: Archivo::class, mappedBy: 'mision')]
    private Collection $archivos;

    public function __construct()
    {
        $this->archivos = new ArrayCollection();
    }

    public function __toString(): string
    {
        return 'Mision #'.($this->id ?? '');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFechaPlanificada(): ?\DateTime
    {
        return $this->fechaPlanificada;
    }

    public function setFechaPlanificada(\DateTime $fechaPlanificada): static
    {
        $this->fechaPlanificada = $fechaPlanificada;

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

    public function getObservaciones(): ?string
    {
        return $this->observaciones;
    }

    public function setObservaciones(?string $observaciones): static
    {
        $this->observaciones = $observaciones;

        return $this;
    }

    public function getParcela(): ?Parcela
    {
        return $this->parcela;
    }

    public function setParcela(?Parcela $parcela): static
    {
        $this->parcela = $parcela;

        return $this;
    }

    public function getDron(): ?Dron
    {
        return $this->dron;
    }

    public function setDron(?Dron $dron): static
    {
        $this->dron = $dron;

        return $this;
    }

    public function getPiloto(): ?User
    {
        return $this->piloto;
    }

    public function setPiloto(?User $piloto): static
    {
        $this->piloto = $piloto;

        return $this;
    }

    public function getInsumo(): ?Insumo
    {
        return $this->insumo;
    }

    public function setInsumo(?Insumo $insumo): static
    {
        $this->insumo = $insumo;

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
            $archivo->setMision($this);
        }

        return $this;
    }

    public function removeArchivo(Archivo $archivo): static
    {
        if ($this->archivos->removeElement($archivo)) {
            // set the owning side to null (unless already changed)
            if ($archivo->getMision() === $this) {
                $archivo->setMision(null);
            }
        }

        return $this;
    }
}
