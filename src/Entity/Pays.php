<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\PaysRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Cms
 */
#[ORM\Entity(repositoryClass: PaysRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Pays implements \Stringable
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private int $id;

    #[ORM\Column(name: 'code', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    private ?int $code = null;

    #[ORM\Column(name: 'alpha2', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $alpha2 = null;

    #[ORM\Column(name: 'alpha3', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $alpha3 = null;

    #[ORM\Column(name: 'nomEN', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $nomEN = null;

    #[ORM\Column(name: 'nomFR', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $nomFR = null;

    public function __toString(): string
    {
        return (string) $this->getNomFR();
    }

    /**
     * Get nomFR
     *
     * @return string
     */
    public function getNomFR(): ?string
    {
        return $this->nomFR;
    }

    /**
     * Set nomFR
     *
     * @param string $nomFR
     */
    public function setNomFR(?string $nomFR): static
    {
        $this->nomFR = $nomFR;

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
     * Get code
     *
     * @return integer
     */
    public function getCode(): ?int
    {
        return $this->code;
    }

    /**
     * Set code
     *
     * @param integer $code
     */
    public function setCode(?int $code): static
    {
        $this->code = $code;

        return $this;
    }

    /**
     * Get alpha2
     *
     * @return string
     */
    public function getAlpha2(): ?string
    {
        return $this->alpha2;
    }

    /**
     * Set alpha2
     *
     * @param string $alpha2
     */
    public function setAlpha2(?string $alpha2): static
    {
        $this->alpha2 = $alpha2;

        return $this;
    }

    /**
     * Get alpha3
     *
     * @return string
     */
    public function getAlpha3(): ?string
    {
        return $this->alpha3;
    }

    /**
     * Set alpha3
     *
     * @param string $alpha3
     */
    public function setAlpha3(?string $alpha3): static
    {
        $this->alpha3 = $alpha3;

        return $this;
    }

    /**
     * Get nomEN
     *
     * @return string
     */
    public function getNomEN(): ?string
    {
        return $this->nomEN;
    }

    /**
     * Set nomEN
     *
     * @param string $nomEN
     */
    public function setNomEN(?string $nomEN): static
    {
        $this->nomEN = $nomEN;

        return $this;
    }
}
