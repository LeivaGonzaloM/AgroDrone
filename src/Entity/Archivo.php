<?php

namespace App\Entity;

use App\Repository\ArchivoRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: ArchivoRepository::class)]
class Archivo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nombre = null;

    #[ORM\Column(length: 255)]
    private ?string $ruta = null;

    #[ORM\Column(length: 100)]
    private ?string $tipo = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $fechaSubida = null;

    #[ORM\ManyToOne(inversedBy: 'archivos')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $subidoPor = null;

    #[ORM\ManyToOne(inversedBy: 'archivos')]
    private ?Mision $mision = null;

    #[ORM\ManyToOne(inversedBy: 'archivos')]
    private ?Dron $dron = null;

    public function __toString(): string
    {
        return (string) $this->nombre;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    #[Assert\Callback]
    public function validate(ExecutionContextInterface $context): void
    {
        if (null === $this->mision && null === $this->dron) {
            $context->buildViolation('Debe seleccionar una mision o un dron.')
                ->atPath('mision')
                ->addViolation();
        }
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

    public function getRuta(): ?string
    {
        return $this->ruta;
    }

    public function setRuta(string $ruta): static
    {
        $this->ruta = $ruta;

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

    public function getFechaSubida(): ?\DateTime
    {
        return $this->fechaSubida;
    }

    public function setFechaSubida(\DateTime $fechaSubida): static
    {
        $this->fechaSubida = $fechaSubida;

        return $this;
    }

    public function getSubidoPor(): ?User
    {
        return $this->subidoPor;
    }

    public function setSubidoPor(?User $subidoPor): static
    {
        $this->subidoPor = $subidoPor;

        return $this;
    }

    public function getMision(): ?Mision
    {
        return $this->mision;
    }

    public function setMision(?Mision $mision): static
    {
        $this->mision = $mision;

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
}
