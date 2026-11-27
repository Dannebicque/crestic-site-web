<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsHasPartenairesRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * ProjetsHasPartenaires
 */
#[ORM\Entity(repositoryClass: ProjetsHasPartenairesRepository::class)]
class ProjetsHasPartenaires implements Stringable
{
    public $financeur;

    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Projets', inversedBy: 'partenaires')]
    #[ORM\JoinColumn(name: 'projets_id', referencedColumnName: 'id')]
    private ?Projets $projet = null;

    #[ORM\ManyToOne(targetEntity: 'Partenaires', inversedBy: 'projets')]
    private ?Partenaires $partenaire = null;

    public function __toString(): string
    {
        return $this->getProjet().' '.$this->getPartenaire();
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
     * Set partenaire
     *
     */
    public function setPartenaire(?Partenaires $partenaire = null): static
    {
        $this->partenaire = $partenaire;

        return $this;
    }

    /**
     * Get partenaire
     *
     * @return Partenaires
     */
    public function getPartenaire(): ?\App\Entity\Partenaires
    {
        return $this->partenaire;
    }

    /**
     * Get financeur
     *
     * @return boolean
     */
    public function getFinanceur()
    {
        return $this->financeur;
    }

    /**
     * Set financeur
     *
     * @param boolean $financeur
     */
    public function setFinanceur($financeur): static
    {
        $this->financeur = $financeur;

        return $this;
    }
}
