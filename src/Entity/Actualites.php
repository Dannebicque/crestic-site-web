<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ActualitesRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: ActualitesRepository::class)]
#[ORM\Table(name: 'actualites')]
class Actualites
{

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    protected DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    protected DateTime $updated;

    #[ORM\ManyToOne(targetEntity: MembresCrestic::class, fetch: 'EAGER', inversedBy: 'actualites')]
    protected ?MembresCrestic $membreCrestic = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    protected ?string $image = null;

    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private string $titre;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE)]
    protected DateTime $dateactu;

    #[ORM\Column(name: 'interne', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $interne = false;

    #[ORM\Column(name: 'message', type: \Doctrine\DBAL\Types\Types::TEXT)]
    private string $message;

    #[ORM\Column(name: 'slug', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private ?string $slug = null;

    #[ORM\Column(length: 50)]
    private ?string $categorie = 'actualites';

    //UPDATE actualites SET categorie = 'interne' WHERE interne = 1;

    public function __construct()
    {
        $this->created = new DateTime('now');
        $this->updated = new DateTime('now');
        $this->dateactu = new DateTime('now');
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
     * Get titre
     */
    public function getTitre(): string
    {
        return $this->titre;
    }

    /**
     * Set titre
     *
     *
     */
    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    /**
     * Get message
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * Set message
     *
     *
     */
    public function setMessage(string $message): static
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Get slug
     *
     * @return string
     */
    public function getSlug()
    {
        return $this->slug;
    }

    /**
     * Set slug
     *
     * @param string $slug
     */
    public function setSlug($slug): static
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @return string
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * @param string $image
     */
    public function setImage(?string $image): void
    {
        $this->image = $image;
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
     *
     * @return \App\Entity\MembresCrestic
     */
    public function getMembreCrestic(): ?\App\Entity\MembresCrestic
    {
        return $this->membreCrestic;
    }

    /**
     * Set membreCrestic
     *
     */
    public function setMembreCrestic(MembresCrestic $membresCrestic = null): static
    {
        $this->membreCrestic = $membresCrestic;

        return $this;
    }

    /**
     * Set interne
     *
     *
     */
    public function setInterne(bool $interne): static
    {
        $this->interne = $interne;

        return $this;
    }

    /**
     * Get interne
     */
    public function getInterne(): bool
    {
        return $this->interne;
    }

    /**
     * Set dateactu
     *
     *
     */
    public function setDateactu(\DateTime $dateactu): static
    {
        $this->dateactu = $dateactu;

        return $this;
    }

    /**
     * Get dateactu
     */
    public function getDateactu(): \DateTime
    {
        return $this->dateactu;
    }

    public function isPdf(): bool
    {
        //vérifier si l'extension de image est pdf

        return str_ends_with((string) $this->image, '.pdf');
    }

    public function getCategorie(): ?string
    {
        return $this->categorie;
    }

    public function setCategorie(string $categorie): static
    {
        $this->categorie = $categorie;

        return $this;
    }
}
