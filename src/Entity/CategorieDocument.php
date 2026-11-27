<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\CategorieDocumentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategorieDocumentRepository::class)]
class CategorieDocument implements \Stringable
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    private ?string $libelle = null;

    #[ORM\OneToMany(mappedBy: 'categorieParent', targetEntity: CategorieDocument::class)]
    #[ORM\OrderBy(['libelle' => 'ASC'])]
    private Collection $enfants;

    #[ORM\ManyToOne(targetEntity: self::class, inversedBy: 'enfants')]
    private ?self $categorieParent = null;

    #[ORM\OneToMany(mappedBy: 'categorie', targetEntity: DocumentsInternes::class)]
    #[ORM\OrderBy(['fichier' => 'ASC'])]
    private Collection $documentsInternes;

    public function __construct()
    {
        $this->documentsInternes = new ArrayCollection();
        $this->enfants = new ArrayCollection();
    }

    public function __toString(): string
    {
        return (string) $this->getLibelle();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getLibelle(): ?string
    {
        return $this->libelle;
    }

    public function setLibelle(string $libelle): self
    {
        $this->libelle = $libelle;

        return $this;
    }

    public function getCategorieParent(): ?self
    {
        return $this->categorieParent;
    }

    public function setCategorieParent(?self $categorieParent): self
    {
        $this->categorieParent = $categorieParent;

        return $this;
    }

    /**
     * @return Collection<int, DocumentsInternes>
     */
    public function getDocumentsInternes(): Collection
    {
        return $this->documentsInternes;
    }

    public function addDocumentsInterne(DocumentsInternes $documentsInternes): self
    {
        if (!$this->documentsInternes->contains($documentsInternes)) {
            $this->documentsInternes->add($documentsInternes);
            $documentsInternes->setCategorie($this);
        }

        return $this;
    }

    public function removeDocumentsInterne(DocumentsInternes $documentsInternes): self
    {
        // set the owning side to null (unless already changed)
        if ($this->documentsInternes->removeElement($documentsInternes) && $documentsInternes->getCategorie() === $this) {
            $documentsInternes->setCategorie(null);
        }

        return $this;
    }

    /**
     * @return Collection<int, CategorieDocument>
     */
    public function getEnfants(): Collection
    {
        return $this->enfants;
    }

    public function addEnfant(CategorieDocument $categorieDocument): self
    {
        if (!$this->enfants->contains($categorieDocument)) {
            $this->enfants->add($categorieDocument);
            $categorieDocument->setCategorieParent($this);
        }

        return $this;
    }

    public function removeEnfant(CategorieDocument $categorieDocument): self
    {
        // set the owning side to null (unless already changed)
        if ($this->enfants->removeElement($categorieDocument) && $categorieDocument->getCategorieParent() === $this) {
            $categorieDocument->setCategorieParent(null);
        }

        return $this;
    }
}
