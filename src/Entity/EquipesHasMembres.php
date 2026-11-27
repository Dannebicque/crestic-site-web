<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EquipesHasMembresRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;


/**
 * EquipesHasMembres
 */
#[ORM\Entity(repositoryClass: EquipesHasMembresRepository::class)]
class EquipesHasMembres implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Equipes', inversedBy: 'membres')]
    #[ORM\JoinColumn(name: 'equipe_id', referencedColumnName: 'id')]
    private ?Equipes $equipe = null;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', inversedBy: 'equipesHasMembres')]
    #[ORM\JoinColumn(name: 'membreCrestic_id', referencedColumnName: 'id')]
    private ?MembresCrestic $membreCrestic = null;

    public function __toString(): string
    {
        return $this->getEquipe().' '.$this->getMembreCrestic();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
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

    /**
     * Set membre
     *
     * @param MembresCrestic|null $membreCrestic
     */
    public function setMembreCrestic(?MembresCrestic $membreCrestic = null): static
    {
        $this->membreCrestic = $membreCrestic;

        return $this;
    }

    /**
     * Get membre
     *
     * @return MembresCrestic
     */
    public function getMembreCrestic(): ?\App\Entity\MembresCrestic
    {
        return $this->membreCrestic;
    }
}
