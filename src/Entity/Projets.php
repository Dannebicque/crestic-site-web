<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Gedmo\Mapping\Annotation as Gedmo;

/**
 * Projets
 *
 * @Vich\Uploadable
 */
#[ORM\Entity(repositoryClass: ProjetsRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Projets implements Stringable
{

    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $titre = null;

    #[ORM\Column(name: 'description', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $description = null;

    /**
     * @Gedmo\Slug(fields={"titre"})
     */
    #[ORM\Column(length: 128, unique: true, nullable: true)]
    private ?string $slug = null;

    #[ORM\Column(name: 'image', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(name: 'dateDebut', type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE)]
    private ?DateTime $dateDebut = null;

    #[ORM\Column(name: 'definestime', type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE)]
    private ?DateTime $dateFin = null;

    #[ORM\Column(name: 'porteurprojet', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $porteurprojet = null;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', cascade: ['persist'], inversedBy: 'equipes')]
    #[ORM\JoinColumn(name: 'responable_id', referencedColumnName: 'id')]
    #[ORM\OrderBy(['nom' => 'ASC'])]
    private ?MembresCrestic $membresCrestic = null;

    #[ORM\Column(name: 'financement', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $financement = null;

    #[ORM\Column(name: 'identification', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $identification = null;

    #[ORM\Column(name: 'url', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(name: 'budgetGlobal', nullable: true)]
    private ?float $budgetGlobal = null;

    #[ORM\Column(name: 'actif', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $actif = true;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated;

    #[ORM\Column(name: 'video', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $video = null;

    #[ORM\Column(name: 'projetInternational', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $projetInternational = false;

    #[ORM\Column(name: 'projetValorisation', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $projetValorisation = false;

    #[ORM\Column(name: 'projetThese', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $projetThese = false;

    #[ORM\Column(name: 'projetRi', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $projetRi = false;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::STRING, length: 30, nullable: true)]
    private ?string $typeprojet = null;

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: 'ProjetsHasEquipes', cascade: ['persist'])]
    private Collection $equipes;

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: 'ProjetsHasMembres', cascade: ['persist'])]
    private Collection $membres;

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: 'ProjetsHasPartenaires', cascade: ['persist'])]
    private Collection $partenaires;

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: ProjetsHasFinanceurs::class, cascade: ['persist'])]
    private Collection $financeurs;

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: 'ProjetsHasPlateformes', cascade: ['persist'])]
    private Collection $plateformes;

    #[ORM\OneToMany(mappedBy: 'projet', targetEntity: 'ProjetsHasSliders', cascade: ['persist'])]
    private Collection $sliders;


    #[ORM\OneToMany(mappedBy: 'projets', targetEntity: 'Emplois', fetch: 'EAGER')]
    private Collection $emplois;

    #[ORM\ManyToOne(targetEntity: 'CategorieProjet', inversedBy: 'projets')]
    private ?CategorieProjet $categorieProjet = null;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->created = new DateTime('now');
        $this->updated = new DateTime('now');

        $this->equipes = new ArrayCollection();
        $this->membres = new ArrayCollection();
        $this->partenaires = new ArrayCollection();
        $this->plateformes = new ArrayCollection();
        $this->sliders = new ArrayCollection();
        $this->emplois = new ArrayCollection();
    }

    public function __toString(): string
    {
        return '' . $this->getTitre();
    }

    /**
     * Get titre
     *
     * @return string
     */
    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(?string $titre): static
    {
        $this->titre = $titre;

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
     * Get description
     *
     * @return string
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Set description
     *
     * @param string $description
     */
    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    /**
     * Get dateDebut
     *
     * @return \DateTime
     */
    public function getDateDebut(): ?\DateTime
    {
        return $this->dateDebut;
    }

    /**
     * Set dateDebut
     *
     * @param \DateTime $dateDebut
     */
    public function setDateDebut(?\DateTime $dateDebut): static
    {
        $this->dateDebut = $dateDebut;

        return $this;
    }

    /**
     * Get dateFin
     *
     * @return \DateTime
     */
    public function getDateFin(): ?\DateTime
    {
        return $this->dateFin;
    }

    /**
     * Set dateFin
     *
     * @param \DateTime $dateFin
     */
    public function setDateFin(?\DateTime $dateFin): static
    {
        $this->dateFin = $dateFin;

        return $this;
    }

    /**
     * Get financement
     *
     * @return string
     */
    public function getFinancement(): ?string
    {
        return $this->financement;
    }

    /**
     * Set financement
     *
     * @param string $financement
     */
    public function setFinancement(?string $financement): static
    {
        $this->financement = $financement;

        return $this;
    }

    /**
     * Get identification
     *
     * @return string
     */
    public function getIdentification(): ?string
    {
        return $this->identification;
    }

    /**
     * Set identification
     *
     * @param string $identification
     */
    public function setIdentification(?string $identification): static
    {
        $this->identification = $identification;

        return $this;
    }

    public function getBudgetGlobal(): ?float
    {
        return $this->budgetGlobal;
    }

    public function setBudgetGlobal(?float $budgetGlobal): static
    {
        $this->budgetGlobal = $budgetGlobal;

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

    /**
     * Get actif
     */
    public function getActif(): bool
    {
        return $this->actif;
    }

    /**
     * Set actif
     *
     *
     */
    public function setActif(bool $actif): static
    {
        $this->actif = $actif;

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
     */
    public function setImage(?string $image): static
    {
        $this->image = $image;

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
     * Get responsable
     *
     * @return MembresCrestic
     */
    public function getResponsable()
    {
        return $this->membresCrestic;
    }

    /**
     * Set responsable
     *
     */
    public function setResponsable(MembresCrestic $membresCrestic = null): static
    {
        $this->membresCrestic = $membresCrestic;

        return $this;
    }

    /**
     * Get url
     *
     * @return string
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Set url
     *
     * @param string $url
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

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
     * Get projetInternational
     */
    public function getProjetInternational(): bool
    {
        return $this->projetInternational;
    }

    /**
     * Set projetInternational
     *
     *
     */
    public function setProjetInternational(bool $projetInternational): static
    {
        $this->projetInternational = $projetInternational;

        return $this;
    }

    /**
     * Get projetValorisation
     */
    public function getProjetValorisation(): bool
    {
        return $this->projetValorisation;
    }

    /**
     * Set projetValorisation
     *
     *
     */
    public function setProjetValorisation(bool $projetValorisation): static
    {
        $this->projetValorisation = $projetValorisation;

        return $this;
    }

    /**
     * Get projetThese
     */
    public function getProjetThese(): bool
    {
        return $this->projetThese;
    }

    /**
     * Set projetThese
     *
     *
     */
    public function setProjetThese(bool $projetThese): static
    {
        $this->projetThese = $projetThese;

        return $this;
    }

    /**
     * Get projetRi
     */
    public function getProjetRi(): bool
    {
        return $this->projetRi;
    }

    /**
     * Set projetRi
     *
     *
     */
    public function setProjetRi(bool $projetRi): static
    {
        $this->projetRi = $projetRi;

        return $this;
    }

    /**
     * Add equipe
     *
     */
    public function addEquipe(ProjetsHasEquipes $projetsHasEquipes): static
    {
        $this->equipes[] = $projetsHasEquipes;

        return $this;
    }

    /**
     * Remove equipe
     */
    public function removeEquipe(ProjetsHasEquipes $projetsHasEquipes): void
    {
        $this->equipes->removeElement($projetsHasEquipes);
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
    public function addMembre(ProjetsHasMembres $projetsHasMembres): static
    {
        $this->membres[] = $projetsHasMembres;

        return $this;
    }

    /**
     * Remove membre
     */
    public function removeMembre(ProjetsHasMembres $projetsHasMembres): void
    {
        $this->membres->removeElement($projetsHasMembres);
    }

    /**
     * Get membres
     */
    public function getMembres(): \Doctrine\Common\Collections\Collection
    {
        return $this->membres;
    }

    /**
     * Add partenaire
     *
     */
    public function addPartenaire(ProjetsHasPartenaires $projetsHasPartenaires): static
    {
        $this->partenaires[] = $projetsHasPartenaires;

        return $this;
    }

    /**
     * Remove partenaire
     */
    public function removePartenaire(ProjetsHasPartenaires $projetsHasPartenaires): void
    {
        $this->partenaires->removeElement($projetsHasPartenaires);
    }

    /**
     * Get partenaires
     */
    public function getPartenaires(): \Doctrine\Common\Collections\Collection
    {
        return $this->partenaires;
    }

    /**
     * Add plateforme
     *
     */
    public function addPlateforme(ProjetsHasPlateformes $projetsHasPlateformes): static
    {
        $this->plateformes[] = $projetsHasPlateformes;

        return $this;
    }

    /**
     * Remove plateforme
     */
    public function removePlateforme(ProjetsHasPlateformes $projetsHasPlateformes): void
    {
        $this->plateformes->removeElement($projetsHasPlateformes);
    }

    /**
     * Get plateformes
     */
    public function getPlateformes(): \Doctrine\Common\Collections\Collection
    {
        return $this->plateformes;
    }

    /**
     * Add plateformes
     *
     */
    public function addPlateformes(ProjetsHasPlateformes $projetsHasPlateformes): static
    {
        $this->plateformes[] = $projetsHasPlateformes;

        return $this;
    }

    /**
     * Remove slider
     */
    public function removeSlider(ProjetsHasSliders $projetsHasSliders): void
    {
        $this->sliders->removeElement($projetsHasSliders);
    }

    /**
     * Get sliders
     */
    public function getSliders(): \Doctrine\Common\Collections\Collection
    {
        return $this->sliders;
    }

    /**
     * Add slider
     *
     */
    public function addSlider(ProjetsHasSliders $projetsHasSliders): static
    {
        $this->sliders[] = $projetsHasSliders;

        return $this;
    }

    /**
     * Add emploi
     *
     */
    public function addEmploi(Emplois $emplois): static
    {
        $this->emplois[] = $emplois;

        return $this;
    }

    /**
     * Remove emploi
     */
    public function removeEmploi(Emplois $emplois): void
    {
        $this->emplois->removeElement($emplois);
    }

    /**
     * Get emploi
     */
    public function getEmplois(): \Doctrine\Common\Collections\Collection
    {
        return $this->emplois;
    }

    /**
     * Add emplois
     *
     */
    public function addEmplois(Emplois $emplois): static
    {
        $this->emplois[] = $emplois;

        return $this;
    }

    /**
     * Remove emplois
     */
    public function removeEmplois(Emplois $emplois): void
    {
        $this->emplois->removeElement($emplois);
    }

    /**
     * Add financeur
     *
     */
    public function addFinanceur(ProjetsHasFinanceurs $projetsHasFinanceurs): static
    {
        $this->financeurs[] = $projetsHasFinanceurs;

        return $this;
    }

    /**
     * Remove financeur
     */
    public function removeFinanceur(ProjetsHasFinanceurs $projetsHasFinanceurs): void
    {
        $this->financeurs->removeElement($projetsHasFinanceurs);
    }

    /**
     * Get financeurs
     *
     * @return \Doctrine\Common\Collections\Collection<int, \App\Entity\ProjetsHasFinanceurs>
     */
    public function getFinanceurs(): \Doctrine\Common\Collections\Collection
    {
        return $this->financeurs;
    }

    /**
     * @return string
     */
    public function getTypeprojet(): ?string
    {
        return $this->typeprojet;
    }

    public function setTypeprojet(?string $typeprojet): void
    {
        $this->typeprojet = $typeprojet;
    }



    /**
     * Set categorie
     *
     */
    public function setCategorie(CategorieProjet $categorieProjet = null): static
    {
        $this->categorieProjet = $categorieProjet;

        return $this;
    }

    /**
     * Get categorie
     *
     * @return \App\Entity\CategorieProjet
     */
    public function getCategorie()
    {
        return $this->categorieProjet;
    }

    /**
     * Set porteurprojet
     *
     * @param string $porteurprojet
     */
    public function setPorteurprojet(?string $porteurprojet): static
    {
        $this->porteurprojet = $porteurprojet;

        return $this;
    }

    /**
     * Get porteurprojet
     *
     * @return string
     */
    public function getPorteurprojet(): ?string
    {
        return $this->porteurprojet;
    }
}
