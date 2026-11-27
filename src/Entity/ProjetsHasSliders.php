<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ProjetsHasSlidersRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * ProjetsHasSliders
 */
#[ORM\Entity(repositoryClass: ProjetsHasSlidersRepository::class)]
class ProjetsHasSliders implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Projets', inversedBy: 'sliders')]
    #[ORM\JoinColumn(name: 'projets_id', referencedColumnName: 'id')]
    private ?Projets $projet = null;

    #[ORM\ManyToOne(targetEntity: 'Slider', cascade: ['persist'], inversedBy: 'projets')]
    private ?Slider $slider = null;


    public function __toString(): string
    {
        return $this->getProjet().' '.$this->getSlider();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }


    /**
     * Set projet
     *
     */
    public function setProjet(?Projets $projet = null): static
    {
        $this->projet = $projet;

        return $this;
    }

    /**
     * Get projet
     *
     * @return Projets
     */
    public function getProjet(): ?\App\Entity\Projets
    {
        return $this->projet;
    }

    /**
     * Set slider
     *
     */
    public function setSlider(?Slider $slider = null): static
    {
        $this->slider = $slider;

        return $this;
    }

    /**
     * Get slider
     *
     * @return Slider
     */
    public function getSlider(): ?\App\Entity\Slider
    {
        return $this->slider;
    }
}
