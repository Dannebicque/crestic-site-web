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
    private ?Emplois $emploi = null;

    #[ORM\ManyToOne(targetEntity: 'Projets')]
    private ?Projets $projet = null;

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
    public function setEmploi(?Emplois $emploi = null): static
    {
        $this->emploi = $emploi;

        return $this;
    }

    /**
     * Get emploi
     *
     * @return \App\Entity\Emplois
     */
    public function getEmploi(): ?\App\Entity\Emplois
    {
        return $this->emploi;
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
