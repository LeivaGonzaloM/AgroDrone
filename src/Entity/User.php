<?php

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\UniqueConstraint(name: 'UNIQ_IDENTIFIER_EMAIL', fields: ['email'])]
#[UniqueEntity(fields: ['email'], message: 'There is already an account with this email')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    /**
     * @var list<string> The user roles
     */
    #[ORM\Column]
    private array $roles = [];

    /**
     * @var string The hashed password
     */
    #[ORM\Column]
    private ?string $password = null;

    #[ORM\Column(length: 100)]
    private ?string $nombre = null;

    #[ORM\Column(length: 100)]
    private ?string $apellido = null;

    #[ORM\Column]
    private bool $activo = true;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $fechaCreacion = null;

    /**
     * @var Collection<int, Mision>
     */
    #[ORM\OneToMany(targetEntity: Mision::class, mappedBy: 'piloto')]
    private Collection $misions;

    /**
     * @var Collection<int, Archivo>
     */
    #[ORM\OneToMany(targetEntity: Archivo::class, mappedBy: 'subidoPor')]
    private Collection $archivos;

    /**
     * @var Collection<int, Mantenimiento>
     */
    #[ORM\OneToMany(targetEntity: Mantenimiento::class, mappedBy: 'tecnico')]
    private Collection $mantenimientos;

    /**
     * @var Collection<int, LogEvento>
     */
    #[ORM\OneToMany(targetEntity: LogEvento::class, mappedBy: 'usuario')]
    private Collection $logEventos;

    public function __construct()
    {
        $this->fechaCreacion = new \DateTime();
        $this->activo = true;
        $this->misions = new ArrayCollection();
        $this->archivos = new ArrayCollection();
        $this->mantenimientos = new ArrayCollection();
        $this->logEventos = new ArrayCollection();
    }

    public function __toString(): string
    {
        return trim(($this->nombre ?? '').' '.($this->apellido ?? '')) ?: (string) $this->email;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    /**
     * A visual identifier that represents this user.
     *
     * @see UserInterface
     */
    public function getUserIdentifier(): string
    {
        return (string) $this->email;
    }

    /**
     * @see UserInterface
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        // guarantee every user at least has ROLE_USER
        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }

    /**
     * @param list<string> $roles
     */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    /**
     * @see PasswordAuthenticatedUserInterface
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(string $password): static
    {
        $this->password = $password;

        return $this;
    }

    /**
     * Ensure the session doesn't contain actual password hashes by CRC32C-hashing them, as supported since Symfony 7.3.
     */
    public function __serialize(): array
    {
        $data = (array) $this;
        $data["\0" . self::class . "\0password"] = hash('crc32c', $this->password);
        
        return $data;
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

    public function getApellido(): ?string
    {
        return $this->apellido;
    }

    public function setApellido(string $apellido): static
    {
        $this->apellido = $apellido;

        return $this;
    }

    public function isActivo(): bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): static
    {
        $this->activo = $activo;

        return $this;
    }

    public function getFechaCreacion(): ?\DateTime
    {
        return $this->fechaCreacion;
    }

    public function setFechaCreacion(\DateTime $fechaCreacion): static
    {
        $this->fechaCreacion = $fechaCreacion;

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
            $mision->setPiloto($this);
        }

        return $this;
    }

    public function removeMision(Mision $mision): static
    {
        if ($this->misions->removeElement($mision)) {
            // set the owning side to null (unless already changed)
            if ($mision->getPiloto() === $this) {
                $mision->setPiloto(null);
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
            $archivo->setSubidoPor($this);
        }

        return $this;
    }

    public function removeArchivo(Archivo $archivo): static
    {
        if ($this->archivos->removeElement($archivo)) {
            // set the owning side to null (unless already changed)
            if ($archivo->getSubidoPor() === $this) {
                $archivo->setSubidoPor(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, LogEvento>
     */
    public function getLogEventos(): Collection
    {
        return $this->logEventos;
    }

    public function addLogEvento(LogEvento $logEvento): static
    {
        if (!$this->logEventos->contains($logEvento)) {
            $this->logEventos->add($logEvento);
            $logEvento->setUsuario($this);
        }

        return $this;
    }

    public function removeLogEvento(LogEvento $logEvento): static
    {
        if ($this->logEventos->removeElement($logEvento)) {
            // set the owning side to null (unless already changed)
            if ($logEvento->getUsuario() === $this) {
                $logEvento->setUsuario(null);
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
            $mantenimiento->setTecnico($this);
        }

        return $this;
    }

    public function removeMantenimiento(Mantenimiento $mantenimiento): static
    {
        if ($this->mantenimientos->removeElement($mantenimiento)) {
            if ($mantenimiento->getTecnico() === $this) {
                $mantenimiento->setTecnico(null);
            }
        }

        return $this;
    }
}
