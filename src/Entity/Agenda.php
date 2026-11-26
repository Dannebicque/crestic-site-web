<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\AgendaRepository;
use DateTime;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AgendaRepository::class)]
class Agenda implements \Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'titre', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $titre = null;


    #[ORM\Column(name: 'description', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(name: 'datedebut', type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE)]
    private ?DateTime $datedebut;

    #[ORM\Column(name: 'datefin', type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE, nullable: true)]
    private ?DateTime $datefin = null;

    #[ORM\Column(name: 'heuredebut', type: \Doctrine\DBAL\Types\Types::TIME_MUTABLE)]
    private ?DateTime $heuredebut = null;


    #[ORM\Column(name: 'heurefin', type: \Doctrine\DBAL\Types\Types::TIME_MUTABLE, nullable: true)]
    private ?DateTime $heurefin = null;


    #[ORM\Column(name: 'lieu', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $lieu = null;

    #[ORM\Column(name: 'type', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $type = null; //Séminaires du laboratoire, Conférences, Soutenances Thèses/HDR, Réunions, Autres évenements

    public function __construct()
    {
        $this->datedebut = new DateTime('now');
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
     * Get datedebut
     *
     * @return \DateTime
     */
    public function getDatedebut(): ?\DateTime
    {
        return $this->datedebut;
    }

    /**
     * Set datedebut
     *
     * @param \DateTime $datedebut
     */
    public function setDatedebut(?\DateTime $datedebut): static
    {
        $this->datedebut = $datedebut;

        return $this;
    }

    /**
     * Get datefin
     *
     * @return \DateTime
     */
    public function getDatefin(): ?\DateTime
    {
        return $this->datefin;
    }

    /**
     * Set datefin
     *
     * @param \DateTime $datefin
     */
    public function setDatefin(?\DateTime $datefin): static
    {
        $this->datefin = $datefin;

        return $this;
    }

    /**
     * Get lieu
     *
     * @return string
     */
    public function getLieu(): ?string
    {
        return $this->lieu;
    }

    /**
     * Set lieu
     *
     * @param string $lieu
     */
    public function setLieu(?string $lieu): static
    {
        $this->lieu = $lieu;

        return $this;
    }

    /**
     * Get type
     *
     * @return string
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * Set type
     *
     * @param string $type
     */
    public function setType(?string $type): static
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get heuredebut
     *
     * @return \DateTime
     */
    public function getHeuredebut(): ?\DateTime
    {
        return $this->heuredebut;
    }

    /**
     * Set heuredebut
     *
     * @param \DateTime $heuredebut
     */
    public function setHeuredebut(?\DateTime $heuredebut): static
    {
        $this->heuredebut = $heuredebut;

        return $this;
    }

    /**
     * Get heurefin
     *
     * @return \DateTime
     */
    public function getHeurefin(): ?\DateTime
    {
        return $this->heurefin;
    }

    /**
     * Set heurefin
     *
     * @param \DateTime $heurefin
     */
    public function setHeurefin(?\DateTime $heurefin): static
    {
        $this->heurefin = $heurefin;

        return $this;
    }
}
