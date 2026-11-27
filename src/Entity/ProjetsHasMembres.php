<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsHasMembresRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * ProjetsHasMembres
 */
#[ORM\Entity(repositoryClass: ProjetsHasMembresRepository::class)]
class ProjetsHasMembres implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', inversedBy: 'projets')]
    #[ORM\JoinColumn(name: 'membreCrestic_id', referencedColumnName: 'id')]
    private ?MembresCrestic $membreCrestic = null;

    #[ORM\ManyToOne(targetEntity: 'Projets', inversedBy: 'membres')]
    #[ORM\JoinColumn(name: 'projet_id', referencedColumnName: 'id')]
    private ?Projets $projet = null;

    public function __toString(): string
    {
        return $this->getProjet().' '.$this->getMembreCrestic();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set membreCrestic
     *
     */
    public function setMembreCrestic(?MembresCrestic $membreCrestic = null): static
    {
        $this->membreCrestic = $membreCrestic;

        return $this;
    }

     /**
     * Get membreCrestic
     *
     * @return MembresCrestic
     */
    public function getMembreCrestic(): ?\App\Entity\MembresCrestic
    {
        return $this->membreCrestic;
    }

    /**
     * Set projet
     *
     */
    public function setProjet(?Projets $projet = null): static
    {
        $this->projet = $projet;

        return $this;
    }

    /**
     * Get projet
     *
     * @return Projets
     */
    public function getProjet(): ?\App\Entity\Projets
    {
        return $this->projet;
    }
}
