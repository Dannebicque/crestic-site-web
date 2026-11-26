<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CategorieProjetRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * CategorieProjet
 */
#[ORM\Entity(repositoryClass: CategorieProjetRepository::class)]
#[ORM\Table(name: 'categorie_projet')]
class CategorieProjet implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'libelle', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private ?string $libelle = null;

    #[ORM\Column(name: 'libelle_en', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private ?string $libelle_en = null;


    #[ORM\OneToMany(mappedBy: 'categorieProjet', targetEntity: Projets::class)]
    #[ORM\OrderBy(['titre' => 'ASC'])]
    private Collection $projets;

    #[ORM\OneToMany(mappedBy: 'categorieProjet', targetEntity: CategorieProjet::class)]
    #[ORM\OrderBy(['ordre' => 'ASC'])]
    private Collection $enfants;

    #[ORM\ManyToOne(targetEntity: CategorieProjet::class, inversedBy: 'enfants')]
    private ?CategorieProjet $categorieProjet = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::INTEGER)]
    private ?int $ordre = null;

    public function __toString(): string
    {
        return $this->getLibelle();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set libelle
     *
     * @param string $libelle
     */
    public function setLibelle(?string $libelle): static
    {
        $this->libelle = $libelle;

        return $this;
    }

    /**
     * Get libelle
     *
     * @return string
     */
    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    /**
     * Set parent
     *
     */
    public function setParent(CategorieProjet $categorieProjet = null): static
    {
        $this->categorieProjet = $categorieProjet;

        return $this;
    }

    /**
     * Get parent
     *
     * @return \App\Entity\CategorieProjet
     */
    public function getParent()
    {
        return $this->categorieProjet;
    }

    /**
     * Set libelleEn
     *
     * @param string $libelleEn
     */
    public function setLibelleEn(?string $libelleEn): static
    {
        $this->libelle_en = $libelleEn;

        return $this;
    }

    /**
     * Get libelleEn
     *
     * @return string
     */
    public function getLibelleEn(): ?string
    {
        return $this->libelle_en;
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->enfants = new ArrayCollection();
    }

    /**
     * Add enfant
     *
     */
    public function addEnfant(CategorieProjet $categorieProjet): static
    {
        $this->enfants[] = $categorieProjet;

        return $this;
    }

    /**
     * Remove enfant
     */
    public function removeEnfant(CategorieProjet $categorieProjet): void
    {
        $this->enfants->removeElement($categorieProjet);
    }

    /**
     * Get enfants
     *
     * @return \Doctrine\Common\Collections\Collection<int, \App\Entity\CategorieProjet>
     */
    public function getEnfants(): \Doctrine\Common\Collections\Collection
    {
        return $this->enfants;
    }

    /**
     * Add projet
     *
     */
    public function addProjet(Projets $projets): static
    {
        $this->projets[] = $projets;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeProjet(Projets $projets): void
    {
        $this->projets->removeElement($projets);
    }

    /**
     * Get projets
     *
     * @return \Doctrine\Common\Collections\Collection<int, \App\Entity\Projets>
     */
    public function getProjets(): \Doctrine\Common\Collections\Collection
    {
        return $this->projets;
    }

    public function getOrdre(): ?int
    {
        return $this->ordre;
    }

    public function setOrdre(int $ordre): self
    {
        $this->ordre = $ordre;

        return $this;
    }
}
