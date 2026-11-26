<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\ConfigurationRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Configuration
 */
#[ORM\Entity(repositoryClass: ConfigurationRepository::class)]
class Configuration implements \Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'cle', type: \Doctrine\DBAL\Types\Types::STRING, length: 100, nullable: true)]
    private ?string $cle = null;

    #[ORM\Column(name: 'value', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $value = null;

    public function __toString(): string
    {
        return "" . $this->getCle();
    }

    /**
     * Get cle
     *
     * @return string
     */
    public function getCle(): ?string
    {
        return $this->cle;
    }

    /**
     * Set cle
     *
     * @param string $cle
     */
    public function setCle(?string $cle): static
    {
        $this->cle = $cle;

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
     * Get value
     *
     * @return string
     */
    public function getValue(): ?string
    {
        return $this->value;
    }

    /**
     * Set value
     *
     * @param string $value
     */
    public function setValue(?string $value): static
    {
        $this->value = $value;

        return $this;
    }

    //todo: écrire une méthode générique pour récupérer la valeur par rapport à une clé ? Devrait peut être, être dans un service ? Comment passer le résultat de la requete dans un service ?
}
