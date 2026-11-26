<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EquipesRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

#[ORM\Entity(repositoryClass: EquipesRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Equipes implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'nom', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(name: 'nomlong', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $nomlong = null;

    #[ORM\Column(name: 'active', type: \Doctrine\DBAL\Types\Types::BOOLEAN, nullable: true)]
    private bool $active = true;

    #[ORM\Column(name: 'themeRecherche', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $themeRecherche = null;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', cascade: ['persist'], inversedBy: 'equipes')]
    #[ORM\JoinColumn(name: 'responsable_id', referencedColumnName: 'id')]
    #[ORM\OrderBy(['nom' => 'ASC'])]
    private ?MembresCrestic $responsable = null;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', cascade: ['persist'], inversedBy: 'coEquipes')]
    #[ORM\JoinColumn(name: 'co_responsable_id', referencedColumnName: 'id')]
    #[ORM\OrderBy(['nom' => 'ASC'])]
    private ?MembresCrestic $coResponsable = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated;

    #[ORM\Column(length: 128, unique: true)]
    private ?string $slug = null;

    #[ORM\OneToMany(mappedBy: 'equipe', targetEntity: 'EquipesHasMembres', cascade: ['persist'])]
    private Collection $membres;

    #[ORM\OneToMany(mappedBy: 'equipe', targetEntity: 'EquipesHasDepartements', cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'departement_id', referencedColumnName: 'id')]
    private Collection $departements;

    #[ORM\OneToMany(mappedBy: 'equipe', targetEntity: 'EquipesHasSliders', cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'slider_id', referencedColumnName: 'id')]
    private Collection $sliders;

    #[ORM\OneToMany(mappedBy: 'equipe', targetEntity: 'ProjetsHasEquipes', cascade: ['persist'])]
    private Collection $projets;

    #[ORM\Column(name: 'image', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(name: 'video', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $video = '';

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->membres = new ArrayCollection();
        $this->projets = new ArrayCollection();
        $this->departements = new ArrayCollection();
        $this->sliders = new ArrayCollection();

        $this->created = new DateTime();
        $this->updated = new DateTime();
    }

    public function __toString(): string
    {
        return $this->getNom() ?? '-';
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
     * Get themeRecherche
     *
     * @return string
     */
    public function getThemeRecherche(): ?string
    {
        return $this->themeRecherche;
    }

    /**
     * Set themeRecherche
     *
     * @param string $themeRecherche
     */
    public function setThemeRecherche(?string $themeRecherche): static
    {
        $this->themeRecherche = $themeRecherche;

        return $this;
    }

    /**
     * Get responsable
     *
     * @return MembresCrestic
     */
    public function getResponsable(): ?\App\Entity\MembresCrestic
    {
        return $this->responsable;
    }

    /**
     * Set responsable
     *
     */
    public function setResponsable(MembresCrestic $membresCrestic = null): static
    {
        $this->responsable = $membresCrestic;

        return $this;
    }

    public function getCoResponsable(): ?\App\Entity\MembresCrestic
    {
        return $this->coResponsable;
    }

    /**
     * Set responsable
     *
     */
    public function setCoResponsable(MembresCrestic $membresCrestic = null): static
    {
        $this->coResponsable = $membresCrestic;

        return $this;
    }

    /**
     * Get created
     *
     * @return \DateTime
     */
    public function getCreated(): ?\DateTime
    {
        return $this->created;
    }

    /**
     * Set created
     *
     * @param \DateTime $created
     */
    public function setCreated(?\DateTime $created): static
    {
        $this->created = $created;

        return $this;
    }

    /**
     * Get updated
     *
     * @return \DateTime
     */
    public function getUpdated(): ?\DateTime
    {
        return $this->updated;
    }

    /**
     * Set updated
     *
     * @param \DateTime $updated
     */
    public function setUpdated(?\DateTime $updated): static
    {
        $this->updated = $updated;

        return $this;
    }

    /**
     * Add membre
     *
     */
    public function addMembre(EquipesHasMembres $equipesHasMembres): static
    {
        $this->membres[] = $equipesHasMembres;

        return $this;
    }

    /**
     * Remove membre
     */
    public function removeMembre(EquipesHasMembres $equipesHasMembres): void
    {
        $this->membres->removeElement($equipesHasMembres);
    }

    /**
     * Get membres
     */
    public function getMembres(): \Doctrine\Common\Collections\Collection
    {
        return $this->membres;
    }


    /**
     * Add departement
     *
     */
    public function addDepartement(EquipesHasDepartements $equipesHasDepartements): static
    {
        $this->departements[] = $equipesHasDepartements;

        return $this;
    }

    /**
     * Remove departements
     */
    public function removeDepartement(EquipesHasMembres $equipesHasMembres): void
    {
        $this->departements->removeElement($equipesHasMembres);
    }

    /**
     * Get departements
     */
    public function getDepartements(): \Doctrine\Common\Collections\Collection
    {
        return $this->departements;
    }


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

    /**
     * Get image
     *
     * @return string
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Set image
     *
     * @param string $image
     */
    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get video
     *
     * @return string
     */
    public function getVideo(): ?string
    {
        return $this->video;
    }

    /**
     * Set video
     *
     * @param string $video
     */
    public function setVideo(?string $video): static
    {
        $this->video = $video;

        return $this;
    }

    /**
     * Get active
     */
    public function getActive(): bool
    {
        return $this->active;
    }

    /**
     * Set active
     *
     *
     */
    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    /**
     * Add slider
     *
     */
    public function addSlider(EquipesHasSliders $equipesHasSliders): static
    {
        $this->sliders[] = $equipesHasSliders;

        return $this;
    }

    /**
     * Remove slider
     */
    public function removeSlider(EquipesHasSliders $equipesHasSliders): void
    {
        $this->sliders->removeElement($equipesHasSliders);
    }

    /**
     * Get sliders
     */
    public function getSliders(): \Doctrine\Common\Collections\Collection
    {
        return $this->sliders;
    }

    /**
     * Add projet
     *
     */
    public function addProjet(ProjetsHasEquipes $projetsHasEquipes): static
    {
        $this->projets[] = $projetsHasEquipes;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeProjet(ProjetsHasEquipes $projetsHasEquipes): void
    {
        $this->projets->removeElement($projetsHasEquipes);
    }

    /**
     * Get projets
     */
    public function getProjets(): \Doctrine\Common\Collections\Collection
    {
        return $this->projets;
    }

    /**
     * Get nomlong
     *
     * @return string
     */
    public function getNomlong(): ?string
    {
        return $this->nomlong;
    }

    /**
     * Set nomlong
     *
     * @param string $nomlong
     */
    public function setNomlong(?string $nomlong): static
    {
        $this->nomlong = $nomlong;

        return $this;
    }
}
