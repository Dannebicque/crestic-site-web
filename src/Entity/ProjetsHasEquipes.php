<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsHasEquipesRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * ProjetsHasEquipes
 */
#[ORM\Entity(repositoryClass: ProjetsHasEquipesRepository::class)]
class ProjetsHasEquipes implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Projets', inversedBy: 'equipes')]
    #[ORM\JoinColumn(name: 'projet_id', referencedColumnName: 'id')]
    private ?Projets $projet = null;

    #[ORM\ManyToOne(targetEntity: 'Equipes', inversedBy: 'projets')]
    #[ORM\JoinColumn(name: 'equipe_id', referencedColumnName: 'id')]
    private ?Equipes $equipe = null;

    public function __toString(): string
    {
        return $this->getProjet().' '.$this->getEquipe();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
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

    /**
     * Set equipe
     *
     */
    public function setEquipe(?Equipes $equipe = null): static
    {
        $this->equipe = $equipe;

        return $this;
    }

    /**
     * Get equipe
     *
     * @return Equipes
     */
    public function getEquipe(): ?\App\Entity\Equipes
    {
        return $this->equipe;
    }
}
