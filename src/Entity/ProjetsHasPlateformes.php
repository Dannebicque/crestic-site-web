<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsHasPlateformesRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * ProjetsHasPlateformes
 */
#[ORM\Entity(repositoryClass: ProjetsHasPlateformesRepository::class)]
class ProjetsHasPlateformes implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Projets', inversedBy: 'plateformes')]
    #[ORM\JoinColumn(name: 'projets_id', referencedColumnName: 'id')]
    private ?Projets $projets = null;

    #[ORM\ManyToOne(targetEntity: 'Plateformes', inversedBy: 'projets')]
    private ?Plateformes $plateformes = null;


    public function __toString(): string
    {
        return $this->getProjet().' '.$this->getPlateforme();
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

    /**
     * Set plateforme
     *
     */
    public function setPlateforme(Plateformes $plateformes = null): static
    {
        $this->plateformes = $plateformes;

        return $this;
    }

    /**
     * Get plateforme
     *
     * @return Plateformes
     */
    public function getPlateforme()
    {
        return $this->plateformes;
    }
}
