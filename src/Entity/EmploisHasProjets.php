<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EmploisHasProjetsRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * EmploisHasProjets
 */
#[ORM\Entity(repositoryClass: EmploisHasProjetsRepository::class)]
class EmploisHasProjets
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Emplois')]
    private ?Emplois $emplois = null;

    #[ORM\ManyToOne(targetEntity: 'Projets')]
    private ?Projets $projets = null;

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set emploi
     *
     */
    public function setEmploi(Emplois $emplois = null): static
    {
        $this->emplois = $emplois;

        return $this;
    }

    /**
     * Get emploi
     *
     * @return Entity\Emplois
     */
    public function getEmploi()
    {
        return $this->emplois;
    }

    /**
     * Set projet
     *
     */
    public function setProjet(Projets $projets = null): static
    {
        $this->projets = $projets;

        return $this;
    }

    /**
     * Get projet
     *
     * @return Projets
     */
    public function getProjet()
    {
        return $this->projets;
    }
}
