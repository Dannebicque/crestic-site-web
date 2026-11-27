<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\OrganigrammeRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * Organigramme
 */
#[ORM\Entity(repositoryClass: OrganigrammeRepository::class)]
class Organigramme implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'membreCrestic_id', referencedColumnName: 'id')]
    private ?MembresCrestic $membreCrestic = null;

    #[ORM\Column(name: 'responsabiliteFonction', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabiliteFonction = null;

    #[ORM\Column(name: 'ordre', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    private int $ordre = 1;


    public function __toString(): string
    {
        return $this->membreCrestic . ' ' . $this->responsabiliteFonction;
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get responsabiliteFonction
     */
    public function getResponsabiliteFonction(): ?string
    {
        return $this->responsabiliteFonction;
    }

    /**
     * Set responsabiliteFonction
     *
     * @param boolean $responsabiliteFonction
     */
    public function setResponsabiliteFonction(?string $responsabiliteFonction): static
    {
        $this->responsabiliteFonction = $responsabiliteFonction;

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
     * Set membreCrestic
     *
     */
    public function setMembreCrestic(?MembresCrestic $membreCrestic = null): static
    {
        $this->membreCrestic = $membreCrestic;

        return $this;
    }

    /**
     * Get ordre
     */
    public function getOrdre(): int
    {
        return $this->ordre;
    }

    /**
     * Set ordre
     *
     *
     */
    public function setOrdre(int $ordre): static
    {
        $this->ordre = $ordre;

        return $this;
    }
}
