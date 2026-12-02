<?php

namespace App\Entity;

use App\Repository\MantenimientoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MantenimientoRepository::class)]
class Mantenimiento
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $fecha = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $descripcion = null;

    #[ORM\Column]
    private ?float $costo = null;

    #[ORM\ManyToOne(inversedBy: 'mantenimientos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Dron $dron = null;

    #[ORM\ManyToOne(inversedBy: 'mantenimientos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $tecnico = null;

    public function __toString(): string
    {
        return 'Mantenimiento #'.($this->id ?? '');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFecha(): ?\DateTime
    {
        return $this->fecha;
    }

    public function setFecha(\DateTime $fecha): static
    {
        $this->fecha = $fecha;

        return $this;
    }

    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }

    public function setDescripcion(string $descripcion): static
    {
        $this->descripcion = $descripcion;

        return $this;
    }

    public function getCosto(): ?float
    {
        return $this->costo;
    }

    public function setCosto(float $costo): static
    {
        $this->costo = $costo;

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

    public function getTecnico(): ?User
    {
        return $this->tecnico;
    }

    public function setTecnico(?User $tecnico): static
    {
        $this->tecnico = $tecnico;

        return $this;
    }
}
