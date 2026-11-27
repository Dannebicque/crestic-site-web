<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\SitesRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * Sites
 */
#[ORM\Entity(repositoryClass: SitesRepository::class)]
class Sites implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'adresse', type: \Doctrine\DBAL\Types\Types::TEXT)]
    private ?string $adresse = null;

    #[ORM\Column(name: 'cp', type: \Doctrine\DBAL\Types\Types::STRING, length: 5)]
    private ?string $cp = null;

    #[ORM\Column(name: 'mail', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $mail = null;

    #[ORM\Column(name: 'ville', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $ville = null;


    #[ORM\Column(name: 'tel', type: \Doctrine\DBAL\Types\Types::STRING, length: 20, nullable: true)]
    private ?string $tel = null;


    #[ORM\Column(name: 'fax', type: \Doctrine\DBAL\Types\Types::STRING, length: 20, nullable: true)]
    private ?string $fax = null;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 100)]
    private ?string $titre = null;

    #[ORM\Column(name: 'map', type: \Doctrine\DBAL\Types\Types::TEXT)]
    private ?string $map = null;

    #[ORM\Column(name: 'principale', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $principale = false;

    #[ORM\ManyToOne(targetEntity: 'MembresCrestic')]
    #[ORM\JoinColumn(name: 'membre_id', referencedColumnName: 'id')]
    private ?MembresCrestic $membreCrestic = null;

    #[ORM\ManyToOne(targetEntity: 'Cms')]
    private ?Cms $cms = null;


    public function __toString(): string
    {
        return "" . $this->getMembreCrestic();
    }

    /**
     * Get membre
     *
     * @return MembresCrestic
     */
    public function getMembreCrestic(): ?\App\Entity\MembresCrestic
    {
        return $this->membreCrestic;
    }

    /**
     * Set membre
     *
     * @param MembresCrestic|null $membreCrestic
     */
    public function setMembreCrestic(?MembresCrestic $membreCrestic = null): static
    {
        $this->membreCrestic = $membreCrestic;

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
     * Get adresse
     *
     * @return string
     */
    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    /**
     * Set adresse
     *
     * @param string $adresse
     */
    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    /**
     * Get cp
     *
     * @return string
     */
    public function getCp(): ?string
    {
        return $this->cp;
    }

    /**
     * Set cp
     *
     * @param string $cp
     */
    public function setCp(?string $cp): static
    {
        $this->cp = $cp;

        return $this;
    }

    /**
     * Get ville
     *
     * @return string
     */
    public function getVille(): ?string
    {
        return $this->ville;
    }

    /**
     * Set ville
     *
     * @param string $ville
     */
    public function setVille(?string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    /**
     * Get tel
     *
     * @return string
     */
    public function getTel(): ?string
    {
        return $this->tel;
    }

    /**
     * Set tel
     *
     * @param string $tel
     */
    public function setTel(?string $tel): static
    {
        $this->tel = $tel;

        return $this;
    }

    /**
     * Get fax
     *
     * @return string
     */
    public function getFax(): ?string
    {
        return $this->fax;
    }

    /**
     * Set fax
     *
     * @param string $fax
     */
    public function setFax(?string $fax): static
    {
        $this->fax = $fax;

        return $this;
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
     * Get map
     *
     * @return string
     */
    public function getMap(): ?string
    {
        return $this->map;
    }

    /**
     * Set map
     *
     * @param string $map
     */
    public function setMap(?string $map): static
    {
        $this->map = $map;

        return $this;
    }

    /**
     * Get principale
     */
    public function getPrincipale(): bool
    {
        return $this->principale;
    }

    /**
     * Set principale
     *
     *
     */
    public function setPrincipale(bool $principale): static
    {
        $this->principale = $principale;

        return $this;
    }

    /**
     * Get mail
     *
     * @return string
     */
    public function getMail(): ?string
    {
        return $this->mail;
    }

    /**
     * Set mail
     *
     * @param string $mail
     */
    public function setMail(?string $mail): static
    {
        $this->mail = $mail;

        return $this;
    }

    /**
     * Get cms
     *
     * @return Cms
     */
    public function getCms(): ?\App\Entity\Cms
    {
        return $this->cms;
    }

    /**
     * Set cms
     *
     */
    public function setCms(?Cms $cms = null): static
    {
        $this->cms = $cms;

        return $this;
    }
}
