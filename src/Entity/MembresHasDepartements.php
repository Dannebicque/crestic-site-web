<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MembresHasDepartementsRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * MembresHasDepartements
 */
#[ORM\Entity(repositoryClass: MembresHasDepartementsRepository::class)]
class MembresHasDepartements implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;


    #[ORM\ManyToOne(targetEntity: MembresCrestic::class, fetch: 'EAGER')]
    private ?MembresCrestic $membre = null;

    #[ORM\ManyToOne(targetEntity: 'Departements')]
    #[ORM\JoinColumn(name: 'departement_id', referencedColumnName: 'id')]
    private ?Departements $departement = null;

    public function __toString(): string
    {
        return $this->getMembre().' '.$this->getDepartement();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    public function getMembre(): ?\App\Entity\MembresCrestic
    {
        return $this->membre;
    }

    public function setMembre(mixed $membre): void
    {
        $this->membre = $membre;
    }

    /**
     * Set departement
     *
     */
    public function setDepartement(?Departements $departement = null): void
    {
        $this->departement = $departement;
    }

    /**
     * Get departement
     *
     * @return Departements
     */
    public function getDepartement(): ?\App\Entity\Departements
    {
        return $this->departement;
    }
}
