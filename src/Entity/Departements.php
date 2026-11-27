<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\DepartementsRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * Departements
 */
#[ORM\Entity(repositoryClass: DepartementsRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Departements implements Stringable
{

    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;


    #[ORM\Column(name: 'nom', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(name: 'sigle', type: \Doctrine\DBAL\Types\Types::STRING, length: 20, nullable: true)]
    private ?string $sigle = null;

    #[ORM\Column(name: 'theme', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $theme = null;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', inversedBy: 'departements')]
    #[ORM\JoinColumn(name: 'membreCrestic_id', referencedColumnName: 'id')]
    private ?MembresCrestic $membreCrestic = null;

    #[ORM\OneToMany(mappedBy: 'departement', targetEntity: 'EquipesHasDepartements')]
    private Collection $equipes;

    #[ORM\Column(name: 'slug', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private ?string $slug = null;

    #[ORM\OneToMany(mappedBy: 'departementMembre', targetEntity: 'MembresCrestic')]
    private Collection $membres;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->equipes = new ArrayCollection();
        $this->membres = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->getNom();
    }

    /**
     * Get nom
     *
     * @return string
     */
    public function getNom(): ?string
    {
        return $this->nom;
    }

    /**
     * Set nom
     *
     * @param string $nom
     */
    public function setNom(?string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set id
     *
     * @param $id
     */
    public function setId(int $id): static
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get theme
     *
     * @return string
     */
    public function getTheme(): ?string
    {
        return $this->theme;
    }

    /**
     * Set theme
     *
     * @param string $theme
     */
    public function setTheme(?string $theme): static
    {
        $this->theme = $theme;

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
     * @param MembresCrestic|null $membreCrestic
     */
    public function setMembreCrestic(?MembresCrestic $membreCrestic = null): static
    {
        $this->membreCrestic = $membreCrestic;

        return $this;
    }

    /**
     * Add equipe
     *
     */
    public function addEquipe(EquipesHasDepartements $equipesHasDepartements): static
    {
        $this->equipes[] = $equipesHasDepartements;

        return $this;
    }

    /**
     * Remove equipe
     */
    public function removeEquipe(EquipesHasDepartements $equipesHasDepartements): void
    {
        $this->equipes->removeElement($equipesHasDepartements);
    }

    /**
     * Get equipes
     */
    public function getEquipes(): \Doctrine\Common\Collections\Collection
    {
        return $this->equipes;
    }

    /**
     * Add membre
     *
     */
    public function addMembre(MembresCrestic $membresCrestic): static
    {
        $this->membres[] = $membresCrestic;

        return $this;
    }

    /**
     * Remove membre
     */
    public function removeMembre(MembresCrestic $membresCrestic): void
    {
        $this->membres->removeElement($membresCrestic);
    }

    /**
     * Get membres
     */
    public function getMembres(): \Doctrine\Common\Collections\Collection
    {
        return $this->membres;
    }

    /**
     * Get sigle
     *
     * @return string
     */
    public function getSigle(): ?string
    {
        return $this->sigle;
    }

    /**
     * Set sigle
     *
     * @param string $sigle
     */
    public function setSigle(?string $sigle): static
    {
        $this->sigle = $sigle;

        return $this;
    }

    /**
     * Get slug
     *
     * @return string
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * Set slug
     *
     * @param string $slug
     */
    public function setSlug(?string $slug): static
    {
        $this->slug = $slug;

        return $this;
    }
}
