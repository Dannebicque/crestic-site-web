<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\SliderRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;


/**
 * Slider
 *
 * @Vich\Uploadable
 */
#[ORM\Entity(repositoryClass: SliderRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Slider implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'image', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private string $image = 'noimage.png';

    /**
     * NOTE: This is not a mapped field of entity metadata, just a simple property.
     *
     * @Vich\UploadableField(mapping="slider_images", fileNameProperty="image")
     */
    private ?File $imageFile = null;

    #[ORM\Column(name: 'url', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private ?string $titre = null;

    #[ORM\Column(name: 'texte', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $texte = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated = null;

    #[ORM\OneToMany(mappedBy: 'slider', targetEntity: 'EquipesHasSliders', cascade: ['persist'])]
    private Collection $equipes;

    #[ORM\OneToMany(mappedBy: 'slider', targetEntity: 'ProjetsHasSliders', cascade: ['persist'])]
    private Collection $projets;

    #[ORM\OneToMany(mappedBy: 'slider', targetEntity: 'PlateformesHasSliders', cascade: ['persist'])]
    private Collection $plateformes;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic')]
    #[ORM\OrderBy(['nom' => 'ASC'])]
    private ?MembresCrestic $membresCrestic = null;

    public function __construct()
    {
        $this->equipes = new ArrayCollection();
        $this->projets = new ArrayCollection();
        $this->plateformes = new ArrayCollection();
        $this->created = new DateTime('now');
        $this->updated = new DateTime('now');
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

    /**
     * Set titre
     *
     * @param string $titre
     */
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
     * Get texte
     *
     * @return string
     */
    public function getTexte(): ?string
    {
        return $this->texte;
    }

    /**
     * Set texte
     *
     * @param string $texte
     */
    public function setTexte(?string $texte): static
    {
        $this->texte = $texte;

        return $this;
    }

    /**
     * @return File
     */
    public function getImageFile(): ?\Symfony\Component\HttpFoundation\File\File
    {
        return $this->imageFile;
    }

    /**
     * If manually uploading a file (i.e. not using Symfony Form) ensure an instance
     * of 'UploadedFile' is injected into this setter to trigger the  update. If this
     * bundle's configuration parameter 'inject_on_load' is set to 'true' this setter
     * must be able to accept an instance of 'File' as the bundle will inject one here
     * during Doctrine hydration.
     */
    public function setImageFile(File|UploadedFile $image = null): void
    {
        $this->imageFile = $image;

        if ($image instanceof \Symfony\Component\HttpFoundation\File\File) {
            // It is required that at least one field changes if you are using doctrine
            // otherwise the event listeners won't be called and the file is lost
            $this->setUpdated(new DateTime('now'));
        }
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
     * Add equipe
     *
     */
    public function addEquipe(EquipesHasSliders $equipesHasSliders): static
    {
        $this->equipes[] = $equipesHasSliders;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeEquipe(EquipesHasSliders $equipesHasSliders): void
    {
        $this->equipes->removeElement($equipesHasSliders);
    }

    /**
     * Get equipes
     */
    public function getEquipes(): \Doctrine\Common\Collections\Collection
    {
        return $this->equipes;
    }

    /**
     * Add projet
     *
     */
    public function addProjet(ProjetsHasSliders $projetsHasSliders): static
    {
        $this->projets[] = $projetsHasSliders;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeProjet(ProjetsHasSliders $projetsHasSliders): void
    {
        $this->projets->removeElement($projetsHasSliders);
    }

    /**
     * Get projets
     */
    public function getProjets(): \Doctrine\Common\Collections\Collection
    {
        return $this->projets;
    }

    /**
     * Add plateforme
     *
     */
    public function addPlateforme(PlateformesHasSliders $plateformesHasSliders): static
    {
        $this->plateformes[] = $plateformesHasSliders;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removePlateforme(PlateformesHasSliders $plateformesHasSliders): void
    {
        $this->plateformes->removeElement($plateformesHasSliders);
    }

    /**
     * Get projets
     */
    public function getPlateformes(): \Doctrine\Common\Collections\Collection
    {
        return $this->plateformes;
    }

    /**
     * Get auteur
     *
     * @return \App\Entity\MembresCrestic
     */
    public function getAuteur()
    {
        return $this->membresCrestic;
    }

    /**
     * Set auteur
     *
     */
    public function setAuteur(MembresCrestic $membresCrestic = null): static
    {
        $this->membresCrestic = $membresCrestic;

        return $this;
    }
}
