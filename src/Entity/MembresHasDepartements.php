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
    private ?MembresCrestic $membresCrestic = null;

    #[ORM\ManyToOne(targetEntity: 'Departements', inversedBy: 'equipes')]
    #[ORM\JoinColumn(name: 'departement_id', referencedColumnName: 'id')]
    private ?Departements $departements = null;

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

    /**
     * @return mixed
     */
    public function getMembre()
    {
        return $this->membresCrestic;
    }

    public function setMembre(mixed $membre): void
    {
        $this->membresCrestic = $membre;
    }

    /**
     * Set departement
     *
     */
    public function setDepartement(Departements $departements = null): void
    {
        $this->departements = $departements;
    }

    /**
     * Get departement
     *
     * @return Departements
     */
    public function getDepartement()
    {
        return $this->departements;
    }
}
