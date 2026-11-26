<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsHasFinanceursRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * ProjetsHasFinanceurs
 */
#[ORM\Entity(repositoryClass: ProjetsHasFinanceursRepository::class)]
class ProjetsHasFinanceurs
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Projets', inversedBy: 'financeurs')]
    #[ORM\JoinColumn(name: 'projets_id', referencedColumnName: 'id')]
    private ?Projets $projet = null;

    #[ORM\ManyToOne(targetEntity: Financeurs::class, inversedBy: 'projets')]
    #[ORM\JoinColumn(name: 'financeurs_id', referencedColumnName: 'id')]
    private ?Financeurs $financeur = null;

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
    public function setProjet(Projets $projet = null): static
    {
        $this->projet = $projet;

        return $this;
    }

    /**
     * Get projet
     *
     * @return Projets
     */
    public function getProjet()
    {
        return $this->projet;
    }

    /**
     * Set financeur
     *
     */
    public function setFinanceur(Financeurs $financeur = null): static
    {
        $this->financeur = $financeur;

        return $this;
    }

    /**
     * Get financeur
     *
     * @return Financeurs
     */
    public function getFinanceur()
    {
        return $this->financeur;
    }
}
