<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PlateformesHasSlidersRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * PlateformesHasSliders
 */
#[ORM\Entity(repositoryClass: PlateformesHasSlidersRepository::class)]
class PlateformesHasSliders implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Plateformes', inversedBy: 'sliders')]
    private ?Plateformes $plateforme = null;

    #[ORM\ManyToOne(targetEntity: 'Slider', inversedBy: 'plateformes')]
    private ?Slider $slider = null;

    public function __toString(): string
    {
        return $this->getPlateforme().' '.$this->getSlider();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }


    /**
     * Set plateforme
     *
     */
    public function setPlateforme(?Plateformes $plateforme = null): static
    {
        $this->plateforme = $plateforme;

        return $this;
    }

    /**
     * Get plateforme
     *
     * @return Plateformes
     */
    public function getPlateforme(): ?\App\Entity\Plateformes
    {
        return $this->plateforme;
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
