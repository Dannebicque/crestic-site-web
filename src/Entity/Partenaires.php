<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PartenairesRepository;
use DateTime;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * Partenaires
 *
 * @Vich\Uploadable
 */
#[ORM\Entity(repositoryClass: PartenairesRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Partenaires implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;


    #[ORM\Column(name: 'nom', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $nom = null;


    #[ORM\Column(name: 'url', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(name: 'internationale', type: \Doctrine\DBAL\Types\Types::BOOLEAN, nullable: true)]
    private bool $internationale = false;

    #[ORM\Column(name: 'typePartenaire', type: \Doctrine\DBAL\Types\Types::STRING, length: 1)]
    private ?string $typePartenaire = 'A';


    #[ORM\Column(name: 'image', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $image = null;

    /**
     * NOTE: This is not a mapped field of entity metadata, just a simple property.
     *
     * @Vich\UploadableField(mapping="partenaires_images", fileNameProperty="image")
     */
    private ?File $imageFile = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created = null;


    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated = null;

    #[ORM\OneToMany(mappedBy: 'partenaire', targetEntity: 'ProjetsHasPartenaires', cascade: ['persist'])]
    private Collection $projets;

    public function __construct()
    {
        $this->projets = new ArrayCollection();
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
     * Get internationale
     */
    public function getInternationale(): bool
    {
        return $this->internationale;
    }

    /**
     * Set internationale
     *
     *
     */
    public function setInternationale(bool $internationale): static
    {
        $this->internationale = $internationale;

        return $this;
    }

    /**
     * Add projet
     *
     */
    public function addProjet(ProjetsHasPartenaires $projetsHasPartenaires): static
    {
        $this->projets[] = $projetsHasPartenaires;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeProjet(ProjetsHasPartenaires $projetsHasPartenaires): void
    {
        $this->projets->removeElement($projetsHasPartenaires);
    }

    /**
     * Get projets
     */
    public function getProjets(): \Doctrine\Common\Collections\Collection
    {
        return $this->projets;
    }

    /**
     * Get typePartenaire
     *
     * @return string
     */
    public function getTypePartenaire(): ?string
    {
        return $this->typePartenaire;
    }

    /**
     * Set typePartenaire
     *
     * @param string $typePartenaire
     */
    public function setTypePartenaire(?string $typePartenaire): static
    {
        $this->typePartenaire = $typePartenaire;

        return $this;
    }

    /**
     * Get typePartenaireLong
     */
    public function getTypePartenaireLong(): string
    {
        if ($this->typePartenaire === 'A') {
            return 'Académique';
        }

        return 'Industriel';
    }
}
