<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ActivitesRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Activites
 */
#[ORM\Entity(repositoryClass: ActivitesRepository::class)]
#[ORM\Table(name: 'activites')]
class Activites
{
    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    protected DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    protected DateTime $updated;

    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 150)]
    private string $titre;

    #[ORM\Column(name: 'texte', type: \Doctrine\DBAL\Types\Types::TEXT)]
    private string $texte;

    public function __construct(#[ORM\ManyToOne(targetEntity: MembresCrestic::class, fetch: 'EAGER', inversedBy: 'activites')]
    protected MembresCrestic $membreCrestic)
    {
        $this->created = new DateTime();
        $this->updated = new DateTime();
    }

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updated = new DateTime();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }


    public function setTitre(?String $titre): Activites
    {
        $this->titre = $titre;

        return $this;
    }


    public function getTexte(): ?string
    {
        return $this->texte;
    }

    /**
     * Set texte
     *
     *
     */
    public function setTexte(string $texte): static
    {
        $this->texte = $texte;

        return $this;
    }

    /**
     * Get created
     */
    public function getCreated(): \DateTime
    {
        return $this->created;
    }

    /**
     * Set created
     *
     *
     */
    public function setCreated(\DateTime $created): static
    {
        $this->created = $created;

        return $this;
    }

    /**
     * Get updated
     */
    public function getUpdated(): \DateTime
    {
        return $this->updated;
    }

    /**
     * Set updated
     *
     *
     */
    public function setUpdated(\DateTime $updated): static
    {
        $this->updated = $updated;

        return $this;
    }

    /**
     * Get membreCrestic
     */
    public function getMembreCrestic(): \App\Entity\MembresCrestic
    {
        return $this->membreCrestic;
    }

    /**
     * Set membreCrestic
     *
     */
    public function setMembreCrestic(?MembresCrestic $membresCrestic = null): static
    {
        $this->membreCrestic = $membresCrestic;

        return $this;
    }
}
