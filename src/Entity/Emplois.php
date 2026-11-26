<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EmploisRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use Stringable;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

/**
 * Emplois
 * @Vich\Uploadable
 */
#[ORM\Entity(repositoryClass: EmploisRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Emplois implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $titre = null;

    #[ORM\Column(name: 'resume', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $resume = null;

    #[ORM\Column(name: 'description', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'debut', type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE, nullable: true)]
    private ?DateTime $debut;


    #[ORM\Column(name: 'duree', type: \Doctrine\DBAL\Types\Types::STRING, length: 100, nullable: true)]
    private ?string $duree = null;

    #[ORM\Column(name: 'pourvue', type: \Doctrine\DBAL\Types\Types::BOOLEAN, nullable: true)]
    private bool $pourvue = false;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated;

    /**
     * NOTE: This is not a mapped field of entity metadata, just a simple property.
     *
     * @Vich\UploadableField(mapping="emplois_pdf", fileNameProperty="pdf")
     *
     * @var File
     */
    private $pdfFile = '';


    #[ORM\Column(name: 'pdf', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $pdf = null;


    #[ORM\ManyToOne(targetEntity: 'MembresCrestic', fetch: 'EAGER', inversedBy: 'emplois')]
    private ?MembresCrestic $membresCrestic = null;

    #[ORM\ManyToOne(targetEntity: 'Projets', fetch: 'EAGER', inversedBy: 'emplois')]
    private ?Projets $projets = null;

    #[ORM\Column(length: 20)]
    private ?string $typeEmploi = 'emploi';

    public function __construct()
    {
        $this->debut = new DateTime();
        $this->created = new DateTime();
        $this->updated = new DateTime();
    }

    public function __toString(): string
    {
        return $this->getTitre();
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

    #[ORM\PreUpdate]
    public function preUpdate(): void
    {
        $this->updated = new DateTime();
    }

    /**
     * Get resume
     *
     * @return string
     */
    public function getResume(): ?string
    {
        return $this->resume;
    }

    /**
     * Set resume
     *
     * @param string $resume
     */
    public function setResume(?string $resume): static
    {
        $this->resume = $resume;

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
     * Get debut
     *
     * @return \DateTime
     */
    public function getDebut(): ?\DateTime
    {
        return $this->debut;
    }

    /**
     * Set debut
     *
     * @param \DateTime $debut
     */
    public function setDebut(?\DateTime $debut): static
    {
        $this->debut = $debut;

        return $this;
    }

    /**
     * Get duree
     *
     * @return string
     */
    public function getDuree(): ?string
    {
        return $this->duree;
    }

    /**
     * Set duree
     *
     * @param string $duree
     */
    public function setDuree(?string $duree): static
    {
        $this->duree = $duree;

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
     * @return File
     */
    public function getPdfFile()
    {
        return $this->pdfFile;
    }

    /**
     * If manually uploading a file (i.e. not using Symfony Form) ensure an instance
     * of 'UploadedFile' is injected into this setter to trigger the  update. If this
     * bundle's configuration parameter 'inject_on_load' is set to 'true' this setter
     * must be able to accept an instance of 'File' as the bundle will inject one here
     * during Doctrine hydration.
     */
    public function setPdfFile(File|UploadedFile $image = null): void
    {
        $this->pdfFile = $image;

        if ($image instanceof \Symfony\Component\HttpFoundation\File\File) {
            // It is required that at least one field changes if you are using doctrine
            // otherwise the event listeners won't be called and the file is lost
            $this->updated = new DateTime('now');
        }
    }

    /**
     * Get pdf
     *
     * @return string
     */
    public function getPdf(): ?string
    {
        return $this->pdf;
    }

    /**
     * Set pdf
     *
     * @param string $pdf
     */
    public function setPdf(?string $pdf): static
    {
        $this->pdf = $pdf;

        return $this;
    }

    /**
     * Get projet
     *
     * @return Projets
     */
    public function getProjet()
    {
        return $this->projets;
    }

    /**
     * Set contact
     *
     */
    public function setProjet(Projets $projets = null): static
    {
        $this->projets = $projets;

        return $this;
    }

    /**
     * Get contact
     *
     * @return MembresCrestic
     */
    public function getContact()
    {
        return $this->membresCrestic;
    }

    /**
     * Set contact
     *
     */
    public function setContact(MembresCrestic $membresCrestic = null): static
    {
        $this->membresCrestic = $membresCrestic;

        return $this;
    }

    /**
     * Get pourvue
     */
    public function getPourvue(): bool
    {
        return $this->pourvue;
    }

    /**
     * Set pourvue
     *
     *
     */
    public function setPourvue(bool $pourvue): static
    {
        $this->pourvue = $pourvue;

        return $this;
    }

    public function getTypeEmploi(): ?string
    {
        return $this->typeEmploi;
    }

    public function setTypeEmploi(string $typeEmploi): static
    {
        $this->typeEmploi = $typeEmploi;

        return $this;
    }
}
