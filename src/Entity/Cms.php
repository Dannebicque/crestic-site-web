<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CmsRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

/**
 * Cms
 */
#[ORM\Entity(repositoryClass: CmsRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Cms implements \Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?String $titre = null;

    #[ORM\Column(name: 'texte', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $texte = null;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated;

    #[ORM\Column(length: 250, unique: true)]
    private ?string $slug = null;

    public function __construct()
    {
        $this->created = new DateTime('now');
        $this->updated = new DateTime('now');
    }

    public function __toString(): string
    {
        return (string) $this->getTitre();
    }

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
}
