<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PlateformesRepository;
use DateTime;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Doctrine\Common\Collections\ArrayCollection;

#[ORM\Entity(repositoryClass: PlateformesRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Plateformes implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'nom', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $nom = null;

    #[ORM\Column(name: 'description', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'localisation', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $localisation = null;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', inversedBy: 'plateformes')]
    #[ORM\JoinColumn(name: 'responsable_id', referencedColumnName: 'id')]
    #[ORM\OrderBy(['nom' => 'ASC'])]
    private ?MembresCrestic $membresCrestic = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated = null;

    #[ORM\Column(length: 128, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(name: 'image', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private string $image = 'noimage.png';

    #[ORM\Column(name: 'url', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private string $url = '';

    #[ORM\OneToMany(mappedBy: 'plateforme', targetEntity: 'ProjetsHasPlateformes', cascade: ['persist'])]
    #[ORM\JoinColumn(name: 'projet_id', referencedColumnName: 'id')]
    private Collection $projets;

    #[ORM\OneToMany(mappedBy: 'plateforme', targetEntity: 'PlateformesHasSliders', cascade: ['persist'])]
    private Collection $sliders;

    /**
     * Constructor
     */
    public function __construct()
    {
        $this->projets = new ArrayCollection();
        $this->sliders = new ArrayCollection();
    }

    public function __toString(): string
    {
        return $this->getNom();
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
     * Get localisation
     *
     * @return string
     */
    public function getLocalisation(): ?string
    {
        return $this->localisation;
    }

    /**
     * Set localisation
     *
     * @param string $localisation
     */
    public function setLocalisation(?string $localisation): static
    {
        $this->localisation = $localisation;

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
     * Get image
     */
    public function getImage(): string
    {
        return $this->image;
    }

    /**
     * Set image
     *
     *
     */
    public function setImage(string $image): static
    {
        $this->image = $image;

        return $this;
    }


    /**
     * Get url
     */
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * Set url
     *
     *
     */
    public function setUrl(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Add projet
     *
     */
    public function addProjet(ProjetsHasPlateformes $projetsHasPlateformes): static
    {
        $this->projets[] = $projetsHasPlateformes;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeProjet(ProjetsHasPlateformes $projetsHasPlateformes): void
    {
        $this->projets->removeElement($projetsHasPlateformes);
    }

    /**
     * Get projets
     */
    public function getProjets(): \Doctrine\Common\Collections\Collection
    {
        return $this->projets;
    }

    /**
     * Add slider
     *
     */
    public function addSlider(Slider $slider): static
    {
        $this->sliders[] = $slider;

        return $this;
    }

    /**
     * Remove slider
     */
    public function removeSlider(Slider $slider): void
    {
        $this->sliders->removeElement($slider);
    }

    /**
     * Get sliders
     */
    public function getSliders(): \Doctrine\Common\Collections\Collection
    {
        return $this->sliders;
    }
}
