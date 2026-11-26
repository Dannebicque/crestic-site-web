<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EquipesHasDepartementsRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

#[ORM\Entity(repositoryClass: EquipesHasDepartementsRepository::class)]
class EquipesHasDepartements implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;


    #[ORM\ManyToOne(targetEntity: 'Equipes', fetch: 'EAGER', inversedBy: 'departements')]
    #[ORM\JoinColumn(name: 'equipe_id', referencedColumnName: 'id')]
    private ?Equipes $equipes = null;

    #[ORM\ManyToOne(targetEntity: 'Departements', inversedBy: 'equipes')]
    #[ORM\JoinColumn(name: 'departement_id', referencedColumnName: 'id')]
    private ?Departements $departements = null;

    public function __toString(): string
    {
        return $this->getEquipe().' '.$this->getDepartement();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Set equipe
     *
     */
    public function setEquipe(Equipes $equipes = null): static
    {
        $this->equipes = $equipes;

        return $this;
    }

    /**
     * Get equipe
     *
     * @return Equipes
     */
    public function getEquipe()
    {
        return $this->equipes;
    }

    /**
     * Set departement
     *
     */
    public function setDepartement(Departements $departements = null): static
    {
        $this->departements = $departements;

        return $this;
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
