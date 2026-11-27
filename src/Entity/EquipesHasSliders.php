<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\EquipesHasSlidersRepository;
use Doctrine\ORM\Mapping as ORM;
use Stringable;

/**
 * EquipesHasSliders
 */
#[ORM\Entity(repositoryClass: EquipesHasSlidersRepository::class)]
class EquipesHasSliders implements Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\ManyToOne(targetEntity: 'Equipes', inversedBy: 'sliders')]
    #[ORM\JoinColumn(name: 'equipe_id', referencedColumnName: 'id')]
    private ?Equipes $equipe = null;

    #[ORM\ManyToOne(targetEntity: 'Slider', cascade: ['persist'], inversedBy: 'equipes')]
    #[ORM\JoinColumn(name: 'slider_id', referencedColumnName: 'id')]
    private ?Slider $slider = null;

    public function __toString(): string
    {
        return $this->getEquipe().' '.$this->getSlider();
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
    public function setEquipe(?Equipes $equipe = null): static
    {
        $this->equipe = $equipe;

        return $this;
    }

    /**
     * Get equipe
     *
     * @return Equipes
     */
    public function getEquipe(): ?\App\Entity\Equipes
    {
        return $this->equipe;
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
