<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\MembresCresticRepository;
use DateTime;
use DateTimeInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use JsonException;
use Stringable;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Vich\UploaderBundle\Mapping\Annotation as Vich;
use Gedmo\Mapping\Annotation as Gedmo;
use const JSON_THROW_ON_ERROR;

/**
 * @Vich\Uploadable
 */
#[ORM\Entity(repositoryClass: MembresCresticRepository::class)]
#[ORM\HasLifecycleCallbacks]
class MembresCrestic implements UserInterface, Stringable, PasswordAuthenticatedUserInterface
{
    #[ORM\Column(name: 'id', type: \Doctrine\DBAL\Types\Types::INTEGER)]
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    protected int $id;

    #[ORM\Column(name: 'disciplineHCERES', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $disciplinehceres = null;

    #[ORM\Column(name: 'username', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $username = null;

    #[ORM\Column(nullable: true)]
    private ?string $password = null;

    #[ORM\Column(name: 'email', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(name: 'hdr', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $hdr = false;

    #[ORM\Column(name: 'datenomination', type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE, nullable: true)]
    private ?DateTime $datenomination = null;

    #[ORM\Column(name: 'corpsgrade', type: \Doctrine\DBAL\Types\Types::STRING, length: 50, nullable: true)]
    private ?string $corpsgrade = null;

    #[ORM\Column(name: 'idhal', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $idhal = null;

    #[ORM\Column(name: 'nom', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $nom = null;

    #[ORM\Column(name: 'prenom', type: \Doctrine\DBAL\Types\Types::STRING, length: 255)]
    private ?string $prenom = null;

    #[ORM\Column(name: 'roles', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private string $roles;

    #[ORM\Column(name: 'cnu', type: \Doctrine\DBAL\Types\Types::STRING, length: 5, nullable: true)]
    private ?string $cnu = null;

    #[ORM\Column(name: 'status', type: \Doctrine\DBAL\Types\Types::STRING, length: 7, nullable: true)]
    private ?string $status = null; //PR, MCF, IE, ADM, PUPH, MCU-PH...

    #[ORM\Column(name: 'site', type: \Doctrine\DBAL\Types\Types::STRING, length: 100, nullable: true)]
    private ?string $site = null;

    #[ORM\Column(name: 'batiment', type: \Doctrine\DBAL\Types\Types::STRING, length: 50, nullable: true)]
    private ?string $batiment = null;

    #[ORM\Column(name: 'etage', type: \Doctrine\DBAL\Types\Types::STRING, length: 50, nullable: true)]
    private ?string $etage = null;

    #[ORM\Column(name: 'bureau', type: \Doctrine\DBAL\Types\Types::STRING, length: 20, nullable: true)]
    private ?string $bureau = null;

    #[ORM\Column(name: 'emailPerso', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $emailPerso = null;

    #[ORM\Column(name: 'adresse', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $adresse = null;

    #[ORM\ManyToOne(targetEntity: 'Departements', inversedBy: 'membres')]
    private ?Departements $departementMembre = null;

    #[ORM\OneToMany(mappedBy: 'membreCrestic', targetEntity: 'Actualites')]
    private Collection $actualites;

    #[ORM\OneToMany(mappedBy: 'membreCrestic', targetEntity: Activites::class)]
    private Collection $activites;

    #[ORM\OneToMany(mappedBy: 'contact', targetEntity: 'Emplois')]
    private Collection $emplois;

    #[ORM\OneToMany(mappedBy: 'membreCrestic', targetEntity: 'ProjetsHasMembres')]
    private Collection $projets;

    #[ORM\OneToMany(mappedBy: 'responsable', targetEntity: 'Plateformes')]
    private Collection $plateformes;

    #[ORM\OneToMany(mappedBy: 'membreCrestic', targetEntity: 'EquipesHasMembres')]
    private Collection $equipesHasMembres;

    #[ORM\OneToMany(mappedBy: 'responsable', targetEntity: 'Equipes')]
    private Collection $equipes;

    #[ORM\OneToMany(mappedBy: 'coResponsable', targetEntity: 'Equipes')]
    private Collection $coEquipes;

    #[ORM\OneToMany(mappedBy: 'membreCrestic', targetEntity: 'Departements')]
    private Collection $departements;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $created;

    #[ORM\Column(type: \Doctrine\DBAL\Types\Types::DATETIME_MUTABLE)]
    private ?DateTime $updated;

    /**
     * @Gedmo\Slug(fields={"prenom", "nom"})
     */
    #[ORM\Column(length: 128, unique: true)]
    private ?string $slug = null;

    #[ORM\Column(name: 'image', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $image = null;

    /**
     * NOTE: This is not a mapped field of entity metadata, just a simple property.
     *
     * @Vich\UploadableField(mapping="membresCrestic_images", fileNameProperty="image")
     */
    private ?File $imageFile = null;

    #[ORM\Column(name: 'dateNaissance', type: \Doctrine\DBAL\Types\Types::DATE_MUTABLE, nullable: true)]
    private ?DateTime $dateNaissance = null;

    #[ORM\Column(name: 'adressePerso', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $adressePerso = null;

    #[ORM\Column(name: 'tel', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $tel = null;

    #[ORM\Column(name: 'telPortable', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $telPortable = null;

    #[ORM\Column(name: 'url', type: \Doctrine\DBAL\Types\Types::STRING, length: 255, nullable: true)]
    private ?string $url = null;

    #[ORM\Column(name: 'cv', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $cv = null;

    #[ORM\Column(name: 'cv_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $cv_en = null;

    #[ORM\Column(name: 'themes', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $themes = null;

    #[ORM\Column(name: 'themes_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $themes_en = null;

    #[ORM\Column(name: 'responsabilitesScientifiques', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabilitesScientifiques = null;

    #[ORM\Column(name: 'responsabilitesScientifiques_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabilitesScientifiques_en = null;

    #[ORM\Column(name: 'responsabilitesAdministratives', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabilitesAdministratives = null;

    #[ORM\Column(name: 'responsabilitesAdministratives_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabilitesAdministratives_en = null;

    #[ORM\Column(name: 'evaluation', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $evaluation = null;

    #[ORM\Column(name: 'evaluation_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $evaluation_en = null;

    #[ORM\Column(name: 'editorial', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $editorial = null;

    #[ORM\Column(name: 'editorial_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $editorial_en = null;

    #[ORM\Column(name: 'valorisation', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $valorisation = null;

    #[ORM\Column(name: 'valorisation_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $valorisation_en = null;

    #[ORM\Column(name: 'vulgarisation', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $vulgarisation = null;

    #[ORM\Column(name: 'vulgarisation_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $vulgarisation_en = null;

    #[ORM\Column(name: 'international', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $international = null;

    #[ORM\Column(name: 'international_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $international_en = null;

    #[ORM\Column(name: 'membreAssocie', type: \Doctrine\DBAL\Types\Types::BOOLEAN, nullable: true)]
    private bool $membreAssocie = false;

    #[ORM\Column(name: 'membreConseilLabo', type: \Doctrine\DBAL\Types\Types::BOOLEAN, nullable: true)]
    private bool $membreConseilLabo = false;

    #[ORM\Column(name: 'enseignements', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $enseignements = null;

    #[ORM\Column(name: 'enseignements_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $enseignements_en = null;

    #[ORM\Column(name: 'responsabiliteFonction', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabiliteFonction = null;

    #[ORM\Column(name: 'responsabiliteFonction_en', type: \Doctrine\DBAL\Types\Types::TEXT, nullable: true)]
    private ?string $responsabiliteFonction_en = null;

    #[ORM\Column(name: 'ancienMembresCrestic', type: \Doctrine\DBAL\Types\Types::BOOLEAN)]
    private bool $ancienMembresCrestic = false;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?DateTimeInterface $dateDepart = null;

    /**
     * @var Collection<int, MailingList>
     */
    #[ORM\ManyToMany(targetEntity: MailingList::class, mappedBy: 'MembreCrestic_id')]
    private Collection $mailingLists;

    /**
     * Membres constructor.
     * @throws JsonException
     */
    public function __construct()
    {
        $this->actualites = new ArrayCollection();
        $this->emplois = new ArrayCollection();
        $this->plateformes = new ArrayCollection();
        $this->equipesHasMembres = new ArrayCollection();
        $this->equipes = new ArrayCollection();
        $this->departements = new ArrayCollection();
        $this->activites = new ArrayCollection();
        $this->projets = new ArrayCollection();
        $this->setRoles(["ROLE_UTILISATEUR"]);
        $this->setCreated(new DateTime());
        $this->setUpdated(new DateTime());
        $this->mailingLists = new ArrayCollection();
    }

    /**
     * Get id
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Get image
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * Set image
     *
     *
     */
    public function setImage(?string $image): static
    {
        $this->image = $image;

        return $this;
    }

    /**
     * Get dateNaissance
     */
    public function getDateNaissance(): ?DateTime
    {
        return $this->dateNaissance;
    }

    /**
     * Set dateNaissance
     *
     * @param DateTime $dateNaissance
     */
    public function setDateNaissance(?DateTime $dateNaissance = null): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    /**
     * Get adressePerso
     */
    public function getAdressePerso(): ?string
    {
        return $this->adressePerso;
    }

    /**
     * Set adressePerso
     *
     *
     */
    public function setAdressePerso(?string $adressePerso): static
    {
        $this->adressePerso = $adressePerso;

        return $this;
    }

    /**
     * Get tel
     */
    public function getTel(): ?string
    {
        return $this->tel;
    }

    /**
     * Set tel
     *
     *
     */
    public function setTel(?string $tel): static
    {
        $this->tel = $tel;

        return $this;
    }

    /**
     * Get telPortable
     */
    public function getTelPortable(): ?string
    {
        return $this->telPortable;
    }

    /**
     * Set telPortable
     *
     * @param string $telPortable
     */
    public function setTelPortable(?string $telPortable): static
    {
        $this->telPortable = $telPortable;

        return $this;
    }

    /**
     * Get url
     */
    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * Set url
     *
     *
     */
    public function setUrl(?string $url): static
    {
        $this->url = $url;

        return $this;
    }

    /**
     * Get cv
     */
    public function getCv(): ?string
    {
        return $this->cv;
    }

    /**
     * Set cv
     *
     *
     */
    public function setCv(?string $cv): static
    {
        $this->cv = $cv;

        return $this;
    }

    /**
     * Get themes
     */
    public function getThemes(): ?string
    {
        return $this->themes;
    }

    /**
     * Set themes
     *
     *
     */
    public function setThemes(?string $themes): static
    {
        $this->themes = $themes;

        return $this;
    }

    /**
     * Get responsabilitesScientifiques
     */
    public function getResponsabilitesScientifiques(): ?string
    {
        return $this->responsabilitesScientifiques;
    }

    /**
     * Set responsabilitesScientifiques
     *
     *
     */
    public function setResponsabilitesScientifiques(?string $responsabilitesScientifiques): static
    {
        $this->responsabilitesScientifiques = $responsabilitesScientifiques;

        return $this;
    }

    /**
     * Get responsabilitesAdministratives
     */
    public function getResponsabilitesAdministratives(): ?string
    {
        return $this->responsabilitesAdministratives;
    }

    /**
     * Set responsabilitesAdministratives
     *
     *
     */
    public function setResponsabilitesAdministratives(?string $responsabilitesAdministratives): static
    {
        $this->responsabilitesAdministratives = $responsabilitesAdministratives;

        return $this;
    }

    /**
     * Get valorisation
     */
    public function getValorisation(): ?string
    {
        return $this->valorisation;
    }

    /**
     * Set valorisation
     *
     *
     */
    public function setValorisation(?string $valorisation): static
    {
        $this->valorisation = $valorisation;

        return $this;
    }

    /**
     * Get vulgarisation
     */
    public function getVulgarisation(): ?string
    {
        return $this->vulgarisation;
    }

    /**
     * Set vulgarisation
     *
     *
     */
    public function setVulgarisation(?string $vulgarisation): static
    {
        $this->vulgarisation = $vulgarisation;

        return $this;
    }

    /**
     * Get international
     *
     * @return string
     */
    public function getInternational(): ?string
    {
        return $this->international;
    }

    /**
     * Set international
     *
     * @param string $international
     */
    public function setInternational(?string $international = null): static
    {
        $this->international = $international;

        return $this;
    }

    /**
     * Get enseignements
     */
    public function getEnseignements(): ?string
    {
        return $this->enseignements;
    }

    /**
     * Set enseignements
     *
     *
     */
    public function setEnseignements(?string $enseignements): static
    {
        $this->enseignements = $enseignements;

        return $this;
    }

    /**
     * Get ancienMembresCrestic
     */
    public function getAncienMembresCrestic(): bool
    {
        return $this->ancienMembresCrestic;
    }

    /**
     * Set ancienMembresCrestic
     *
     *
     */
    public function setAncienMembresCrestic(bool $ancienMembresCrestic): static
    {
        $this->ancienMembresCrestic = $ancienMembresCrestic;

        return $this;
    }

    /**
     * Get imageFile
     */
    public function getImageFile(): ?File
    {
        return $this->imageFile;
    }

    /**
     * If manually uploading a file (i.e. not using Symfony Form) ensure an instance
     * of 'UploadedFile' is injected into this setter to trigger the  update. If this
     * bundle's configuration parameter 'inject_on_load' is set to 'true' this setter
     * must be able to accept an instance of 'File' as the bundle will inject one here
     * during Doctrine hydration.
     *
     * @param File|UploadedFile|null $image
     */
    public function setImageFile(File|UploadedFile $image = null): void
    {
        $this->imageFile = $image;

        if ($image instanceof \Symfony\Component\HttpFoundation\File\File) {
            // It is required that at least one field changes if you are using doctrine
            // otherwise the event listeners won't be called and the file is lost
            $this->setUpdated(new DateTime('now'));
        }
    }

    /**
     * Get prenom
     */
    public function getPrenom(): string
    {
        return ucwords((string) $this->prenom);
    }

    /**
     * Set prenom
     *
     *
     */
    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * Convertit l'objet en une représentation sous forme de chaîne.
     *
     * @return string La représentation sous forme de chaîne.
     */
    public function __toString(): string
    {
        return $this->getDisplay();
    }

    /**
     * Obtient une représentation à afficher du membre (prénom et nom formatés).
     *
     * @return string La représentation à afficher du membre.
     */
    public function getDisplay(): string
    {
        return ucfirst((string) $this->prenom) . " " . ucwords(mb_strtolower((string) $this->nom));
    }

    /**
     * Obtient les initiales de l'utilisateur (première lettre du prénom et du nom).
     *
     * @return array|false|string|null Les initiales en majuscules, ou null si le prénom ou le nom ne sont pas définis.
     */
    public function initiales(): array|false|string|null
    {
        $ini = substr((string) $this->prenom, 0, 1) . substr((string) $this->nom, 0, 1);

        return mb_strtoupper($ini);
    }

    /**
     * Get emailPerso
     */
    public function getEmailPerso(): ?string
    {
        return $this->emailPerso;
    }

    /**
     * Set emailPerso
     *
     *
     */
    public function setEmailPerso(?string $emailPerso): static
    {
        $this->emailPerso = $emailPerso;

        return $this;
    }

    /**
     * Get adresse
     */
    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    /**
     * Set adresse
     *
     *
     */
    public function setAdresse(?string $adresse): static
    {
        $this->adresse = $adresse;

        return $this;
    }

    /**
     * Add actualite
     *
     *
     */
    public function addActualite(Actualites $actualites): static
    {
        $this->actualites[] = $actualites;

        return $this;
    }

    /**
     * Remove actualite
     */
    public function removeActualite(Actualites $actualites): void
    {
        $this->actualites->removeElement($actualites);
    }

    /**
     * Get actualites
     */
    public function getActualites(): ArrayCollection|Collection
    {
        return $this->actualites;
    }

    /**
     * Add emploi
     *
     *
     */
    public function addEmploi(Emplois $emplois): static
    {
        $this->emplois[] = $emplois;

        return $this;
    }

    /**
     * Remove emploi
     */
    public function removeEmploi(Emplois $emplois): void
    {
        $this->emplois->removeElement($emplois);
    }

    /**
     * Get emploi
     */
    public function getEmplois(): ArrayCollection|Collection
    {
        return $this->emplois;
    }

    /**
     * Add plateforme
     *
     *
     */
    public function addPlateforme(Plateformes $plateformes): static
    {
        $this->plateformes[] = $plateformes;

        return $this;
    }

    /**
     * Remove plateforme
     */
    public function removePlateforme(Plateformes $plateformes): void
    {
        $this->plateformes->removeElement($plateformes);
    }

    /**
     * Get plateformes
     */
    public function getPlateformes(): ArrayCollection|Collection
    {
        return $this->plateformes;
    }

    /**
     * Add equipesHasMembre
     *
     *
     */
    public function addEquipesHasMembre(EquipesHasMembres $equipesHasMembres): static
    {
        $this->equipesHasMembres[] = $equipesHasMembres;

        return $this;
    }

    /**
     * Remove equipesHasMembre
     */
    public function removeEquipesHasMembre(EquipesHasMembres $equipesHasMembres): void
    {
        $this->equipesHasMembres->removeElement($equipesHasMembres);
    }

    /**
     * Get equipesHasMembres
     */
    public function getEquipesHasMembres(): ArrayCollection|Collection
    {
        return $this->equipesHasMembres;
    }

    /**
     * Add equipe
     *
     *
     */
    public function addEquipe(Equipes $equipes): static
    {
        $this->equipes[] = $equipes;

        return $this;
    }

    /**
     * Remove equipe
     */
    public function removeEquipe(Equipes $equipes): void
    {
        $this->equipes->removeElement($equipes);
    }

    /**
     * Get equipes
     */
    public function getEquipes(): ArrayCollection|Collection
    {
        return $this->equipes;
    }

    public function addCoEquipe(Equipes $equipes): static
    {
        $this->coEquipes[] = $equipes;

        return $this;
    }

    /**
     * Remove equipe
     */
    public function removeCoEquipe(Equipes $equipes): void
    {
        $this->coEquipes->removeElement($equipes);
    }

    /**
     * Get equipes
     */
    public function getCoEquipes(): ArrayCollection|Collection
    {
        return $this->coEquipes;
    }

    /**
     * Add departement
     *
     *
     */
    public function addDepartement(Departements $departements): static
    {
        $this->departements[] = $departements;

        return $this;
    }

    /**
     * Remove departement
     */
    public function removeDepartement(Departements $departements): void
    {
        $this->departements->removeElement($departements);
    }

    /**
     * Get departements
     */
    public function getDepartements(): ArrayCollection|Collection
    {
        return $this->departements;
    }

    /**
     * Get slug
     */
    public function getSlug(): ?string
    {
        return $this->slug;
    }

    /**
     * Set slug
     */
    public function setSlug(): static
    {
        $this->slug = $this->generate_slug($this->prenom . '-' . $this->nom);

        return $this;
    }

    /**
     * Generate slug
     *
     * @param $str
     */
    public function generate_slug($str): string
    {
        $table = [
            'Š' => 'S',
            'š' => 's',
            'Đ' => 'Dj',
            'đ' => 'dj',
            'Ž' => 'Z',
            'ž' => 'z',
            'Č' => 'C',
            'č' => 'c',
            'Ć' => 'C',
            'ć' => 'c',
            'À' => 'A',
            'Á' => 'A',
            'Â' => 'A',
            'Ã' => 'A',
            'Ä' => 'A',
            'Å' => 'A',
            'Æ' => 'A',
            'Ç' => 'C',
            'È' => 'E',
            'É' => 'E',
            'Ê' => 'E',
            'Ë' => 'E',
            'Ì' => 'I',
            'Í' => 'I',
            'Î' => 'I',
            'Ï' => 'I',
            'Ñ' => 'N',
            'Ò' => 'O',
            'Ó' => 'O',
            'Ô' => 'O',
            'Õ' => 'O',
            'Ö' => 'O',
            'Ø' => 'O',
            'Ù' => 'U',
            'Ú' => 'U',
            'Û' => 'U',
            'Ü' => 'U',
            'Ý' => 'Y',
            'Þ' => 'B',
            'ß' => 'Ss',
            'à' => 'a',
            'á' => 'a',
            'â' => 'a',
            'ã' => 'a',
            'ä' => 'a',
            'å' => 'a',
            'æ' => 'a',
            'ç' => 'c',
            'è' => 'e',
            'é' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'ì' => 'i',
            'í' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ð' => 'o',
            'ñ' => 'n',
            'ò' => 'o',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ö' => 'o',
            'ø' => 'o',
            'ù' => 'u',
            'ú' => 'u',
            'û' => 'u',
            'ỳ' => 'y',
            'ý' => 'y',
            'þ' => 'b',
            'ÿ' => 'y',
            'Ŕ' => 'R',
            'ŕ' => 'r',
            '/' => '-',
            ' ' => '-'
        ];

        // -- Remove duplicated spaces
        $stripped = preg_replace(['/\s{2,}/', '/[\t\n]/'], ' ', (string)$str);

        // -- Returns the slug
        return strtolower(strtr($stripped, $table));
    }

    /**
     * Get created
     */
    public function getCreated(): ?DateTime
    {
        return $this->created;
    }

    /**
     * Set created
     *
     *
     */
    public function setCreated(DateTime $created): static
    {
        $this->created = $created;

        return $this;
    }

    /**
     * Get updated
     */
    public function getUpdated(): ?DateTime
    {
        return $this->updated;
    }

    /**
     * Set updated
     *
     * @param $updated
     */
    public function setUpdated(?\DateTime $updated): static
    {
        $this->updated = $updated;

        return $this;
    }

    /**
     * Get etage
     */
    public function getEtage(): ?string
    {
        return $this->etage;
    }

    /**
     * Set etage
     *
     *
     */
    public function setEtage(?string $etage): static
    {
        $this->etage = $etage;

        return $this;
    }

    /**
     * Get responsabiliteFonction
     */
    public function getResponsabiliteFonction(): ?string
    {
        return $this->responsabiliteFonction;
    }

    /**
     * Set responsabiliteFonction
     *
     *
     */
    public function setResponsabiliteFonction(?string $responsabiliteFonction): static
    {
        $this->responsabiliteFonction = $responsabiliteFonction;

        return $this;
    }

    /**
     * Obtient l'auteur au format IEEE (initiales du prénom suivies du nom).
     *
     * @return string L'auteur au format IEEE.
     */
    public function getAuteurIEEE(): string
    {
        return $this->getInitialePrenom() . ' ' . $this->getNom();
    }

    /**
     * Obtient les initiales du prénom de l'auteur.
     *
     * @return string Les initiales du prénom de l'auteur.
     */
    public function getInitialePrenom(): string
    {
        $prenom = str_replace(' ', '-', $this->prenom);
        $tprenom = explode('-', $prenom);

        $texte = '';
        foreach ($tprenom as $item) {
            $texte .= strtoupper(substr($item, 0, 1)) . '. ';
        }

        return $texte;
    }

    /**
     * Get nom
     */
    public function getNom(): string
    {
        return ucwords((string) $this->nom);
    }

    /**
     * Set nom
     *
     *
     */
    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Obtient le nom d'utilisateur.
     *
     * @return string|null Le nom d'utilisateur ou null si non défini.
     */
    public function getUsername(): ?string
    {
        return $this->username;
    }

    /**
     * Définit le nom d'utilisateur.
     *
     * @param string $username Le nom d'utilisateur.
     *
     * @return MembresCrestic L'instance actuelle pour permettre l'enchaînement.
     */
    public function setUsername(string $username): self
    {
        $this->username = $username;

        return $this;
    }

    /**
     * Obtient l'identifiant unique de l'utilisateur.
     *
     * @return string L'identifiant unique de l'utilisateur (nom d'utilisateur).
     */
    public function getUserIdentifier(): string
    {
        return $this->username;
    }

    /**
     * Obtient l'adresse email de l'utilisateur.
     *
     * @return string|null L'adresse email de l'utilisateur ou null si non définie.
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Définit l'adresse email de l'utilisateur.
     *
     * @param string $email L'adresse email de l'utilisateur.
     *
     * @return MembresCrestic L'instance actuelle pour permettre l'enchaînement.
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Obtient le mot de passe de l'utilisateur.
     *
     * @return string|null Le mot de passe de l'utilisateur ou null si non défini.
     */
    public function getPassword(): ?string
    {
        return $this->password;
    }

    /**
     * Get membreAssocie
     */
    public function getMembreAssocie(): bool
    {
        return $this->membreAssocie;
    }

    /**
     * Set membreAssocie
     *
     *
     */
    public function setMembreAssocie(bool $membreAssocie): static
    {
        $this->membreAssocie = $membreAssocie;

        return $this;
    }

    /**
     * Get membreConseilLabo
     */
    public function getMembreConseilLabo(): bool
    {
        return $this->membreConseilLabo;
    }

    /**
     * Set membreConseilLabo
     *
     *
     */
    public function setMembreConseilLabo(bool $membreConseilLabo): static
    {
        $this->membreConseilLabo = $membreConseilLabo;

        return $this;
    }

    /**
     * Obtient la localisation complète de l'auteur (site, bâtiment, bureau).
     *
     * @return string La localisation complète de l'auteur.
     */
    public function getLocalisation(): string
    {
        $loc = [];
        if ($this->getSite() != '') {
            $loc[] = $this->getSite();
        }

        if ($this->getBatiment() != '') {
            $loc[] = 'bât. ' . $this->getBatiment();
        }

        if ($this->getBureau() != '') {
            $loc[] = 'bur. ' . $this->getBureau();
        }

        if ($loc !== []) {
            return implode(', ', $loc);
        } else {
            return '';
        }
    }

    /**
     * Get site
     */
    public function getSite(): ?string
    {
        return $this->site;
    }

    /**
     * Set site
     *
     *
     */
    public function setSite(?string $site): static
    {
        $this->site = $site;

        return $this;
    }

    /**
     * Get batiment
     */
    public function getBatiment(): ?string
    {
        return $this->batiment;
    }

    /**
     * Set batiment
     *
     *
     */
    public function setBatiment(?string $batiment): static
    {
        $this->batiment = $batiment;

        return $this;
    }

    /**
     * Get bureau
     */
    public function getBureau(): ?string
    {
        return $this->bureau;
    }

    /**
     * Set bureau
     *
     *
     */
    public function setBureau(?string $bureau): static
    {
        $this->bureau = $bureau;

        return $this;
    }

    /**
     * Get cnu
     */
    public function getCnu(): ?string
    {
        return $this->cnu;
    }

    /**
     * Set cnu
     *
     *
     */
    public function setCnu(?string $cnu): static
    {
        $this->cnu = $cnu;

        return $this;
    }

    /**
     * Add emplois
     *
     *
     */
    public function addEmplois(Emplois $emplois): static
    {
        $this->emplois[] = $emplois;

        return $this;
    }

    /**
     * Remove emplois
     */
    public function removeEmplois(Emplois $emplois): void
    {
        $this->emplois->removeElement($emplois);
    }

    /**
     * Add projet
     *
     *
     */
    public function addProjet(ProjetsHasMembres $projetsHasMembres): static
    {
        $this->projets[] = $projetsHasMembres;

        return $this;
    }

    /**
     * Remove projet
     */
    public function removeProjet(ProjetsHasMembres $projetsHasMembres): void
    {
        $this->projets->removeElement($projetsHasMembres);
    }

    /**
     * Get projets
     */
    public function getProjets(): ArrayCollection|Collection
    {
        return $this->projets;
    }

    /**
     * Get disciplinehceres
     */
    public function getDisciplinehceres(): ?string
    {
        return $this->disciplinehceres;
    }

    /**
     * Set disciplinehceres
     *
     *
     */
    public function setDisciplinehceres(?string $disciplinehceres): static
    {
        $this->disciplinehceres = $disciplinehceres;

        return $this;
    }

    /**
     * Get datenomination
     */
    public function getDatenomination(): ?DateTime
    {
        return $this->datenomination;
    }

    /**
     * Set datenomination
     *
     *
     */
    public function setDatenomination(?DateTime $datenomination): static
    {
        $this->datenomination = $datenomination;

        return $this;
    }

    /**
     * Obtient la date de départ de l'utilisateur.
     *
     * @return DateTimeInterface|null La date de départ ou null si non définie.
     */
    public function getDateDepart(): ?DateTimeInterface
    {
        return $this->dateDepart;
    }

    /**
     * Définit la date de départ de l'utilisateur.
     *
     * @param DateTimeInterface|null $dateDepart La date de départ.
     *
     * @return self L'instance actuelle pour permettre l'enchaînement.
     */
    public function setDateDepart(?DateTimeInterface $dateDepart): static
    {
        $this->dateDepart = $dateDepart;

        return $this;
    }

    /**
     * Get corpsgrade
     */
    public function getCorpsgrade(): ?string
    {
        return $this->corpsgrade;
    }

    /**
     * Set corpsgrade
     *
     *
     */
    public function setCorpsgrade(?string $corpsgrade): static
    {
        $this->corpsgrade = $corpsgrade;

        return $this;
    }

    /**
     * Get departementMembre
     */
    public function getDepartementMembre(): ?Departements
    {
        return $this->departementMembre;
    }

    /**
     * Set departementMembre
     *
     * @param Departements|null $departements
     */
    public function setDepartementMembre(Departements $departements = null): static
    {
        $this->departementMembre = $departements;

        return $this;
    }

    /**
     * Obtient le statut détaillé de l'auteur.
     *
     * @return string|null Le statut détaillé de l'auteur, incluant HDR si applicable.
     */
    public function getStatutLong(): ?string
    {
        if ($this->getStatus() === 'MCF') {
            if ($this->getHdr()) {
                return 'MCF-HDR';
            } else {
                return $this->getStatus();
            }
        } elseif ($this->getStatus() === 'MCU-PH') {
            if ($this->getHdr()) {
                return 'MCU-PH HDR';
            } else {
                return $this->getStatus();
            }
        } else {
            return $this->getStatus();
        }
    }

    /**
     * Get statut
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * Set status
     *
     *
     */
    public function setStatus(?string $status): static
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get hdr
     */
    public function getHdr(): bool
    {
        return $this->hdr;
    }

    /**
     * Set hdr
     *
     *
     */
    public function setHdr(bool $hdr): static
    {
        $this->hdr = $hdr;

        return $this;
    }

    /**
     * Add activite
     *
     *
     */
    public function addActivite(Activites $activites): static
    {
        $this->activites[] = $activites;

        return $this;
    }

    /**
     * Remove activite
     */
    public function removeActivite(Activites $activites): void
    {
        $this->activites->removeElement($activites);
    }

    /**
     * Get activites
     *
     * @return \Doctrine\Common\Collections\Collection<int, \App\Entity\Activites>
     */
    public function getActivites(): ArrayCollection|Collection
    {
        return $this->activites;
    }

    /**
     * Get evaluation
     */
    public function getEvaluation(): ?string
    {
        return $this->evaluation;
    }

    /**
     * Set evaluation
     *
     *
     */
    public function setEvaluation(?string $evaluation): static
    {
        $this->evaluation = $evaluation;

        return $this;
    }

    /**
     * Get editorial
     */
    public function getEditorial(): ?string
    {
        return $this->editorial;
    }

    /**
     * Set editorial
     *
     *
     */
    public function setEditorial(?string $editorial): static
    {
        $this->editorial = $editorial;

        return $this;
    }

    /**
     * Obtient l'identifiant HAL de l'auteur.
     *
     * @return string|null L'identifiant HAL ou null si non défini.
     */
    public function getIdhal(): ?string
    {
        return $this->idhal;
    }

    /**
     * Définit l'identifiant HAL de l'auteur.
     *
     * @param string $idhal L'identifiant HAL.
     */
    public function setIdhal(?string $idhal): void
    {
        $this->idhal = $idhal;
    }

    /**
     * Obtient le CV en anglais de l'auteur.
     *
     * @return string|null Le CV en anglais ou null si non défini.
     */
    public function getCvEn(): ?string
    {
        return $this->cv_en;
    }

    /**
     * Définit le CV en anglais de l'auteur.
     *
     * @param string $cv_en Le CV en anglais.
     */
    public function setCvEn(?string $cv_en): void
    {
        $this->cv_en = $cv_en;
    }

    /**
     * Obtient les thèmes de recherche en anglais de l'auteur.
     *
     * @return string|null Les thèmes de recherche en anglais ou null si non défini.
     */
    public function getThemesEn(): ?string
    {
        return $this->themes_en;
    }

    /**
     * Définit les thèmes de recherche en anglais de l'auteur.
     *
     * @param string $themes_en Les thèmes de recherche en anglais.
     */
    public function setThemesEn(?string $themes_en): void
    {
        $this->themes_en = $themes_en;
    }

    /**
     * Obtient les responsabilités scientifiques en anglais de l'auteur.
     *
     * @return string|null Les responsabilités scientifiques en anglais ou null si non défini.
     */
    public function getResponsabilitesScientifiquesEn(): ?string
    {
        return $this->responsabilitesScientifiques_en;
    }

    /**
     * Définit les responsabilités scientifiques en anglais de l'auteur.
     *
     * @param string $responsabilitesScientifiques_en Les responsabilités scientifiques en anglais.
     */
    public function setResponsabilitesScientifiquesEn(?string $responsabilitesScientifiques_en): void
    {
        $this->responsabilitesScientifiques_en = $responsabilitesScientifiques_en;
    }

    /**
     * Obtient les responsabilités administratives en anglais de l'auteur.
     *
     * @return string|null Les responsabilités administratives en anglais ou null si non défini.
     */
    public function getResponsabilitesAdministrativesEn(): ?string
    {
        return $this->responsabilitesAdministratives_en;
    }

    /**
     * Définit les responsabilités administratives en anglais de l'auteur.
     *
     * @param string $responsabilitesAdministratives_en Les responsabilités administratives en anglais.
     */
    public function setResponsabilitesAdministrativesEn(?string $responsabilitesAdministratives_en): void
    {
        $this->responsabilitesAdministratives_en = $responsabilitesAdministratives_en;
    }

    /**
     * Obtient l'évaluation en anglais de l'auteur.
     *
     * @return string|null L'évaluation en anglais ou null si non défini.
     */
    public function getEvaluationEn(): ?string
    {
        return $this->evaluation_en;
    }

    /**
     * Définit l'évaluation en anglais de l'auteur.
     *
     * @param string $evaluation_en L'évaluation en anglais.
     */
    public function setEvaluationEn(?string $evaluation_en): void
    {
        $this->evaluation_en = $evaluation_en;
    }

    /**
     * Obtient les responsabilités éditoriales en anglais de l'auteur.
     *
     * @return string|null Les responsabilités éditoriales en anglais ou null si non défini.
     */
    public function getEditorialEn(): ?string
    {
        return $this->editorial_en;
    }

    /**
     * Définit les responsabilités éditoriales en anglais de l'auteur.
     *
     * @param string $editorial_en Les responsabilités éditoriales en anglais.
     */
    public function setEditorialEn(?string $editorial_en): void
    {
        $this->editorial_en = $editorial_en;
    }

    /**
     * Obtient les activités de valorisation en anglais de l'auteur.
     *
     * @return string|null Les activités de valorisation en anglais ou null si non défini.
     */
    public function getValorisationEn(): ?string
    {
        return $this->valorisation_en;
    }

    /**
     * Définit les activités de valorisation en anglais de l'auteur.
     *
     * @param string $valorisation_en Les activités de valorisation en anglais.
     */
    public function setValorisationEn(?string $valorisation_en): void
    {
        $this->valorisation_en = $valorisation_en;
    }

    /**
     * Obtient les activités de vulgarisation en anglais de l'auteur.
     *
     * @return string|null Les activités de vulgarisation en anglais ou null si non défini.
     */
    public function getVulgarisationEn(): ?string
    {
        return $this->vulgarisation_en;
    }

    /**
     * Définit les activités de vulgarisation en anglais de l'auteur.
     *
     * @param string $vulgarisation_en Les activités de vulgarisation en anglais.
     */
    public function setVulgarisationEn(?string $vulgarisation_en): void
    {
        $this->vulgarisation_en = $vulgarisation_en;
    }

    /**
     * Obtient les activités internationales en anglais de l'auteur.
     *
     * @return string|null Les activités internationales en anglais ou null si non défini.
     */
    public function getInternationalEn(): ?string
    {
        return $this->international_en;
    }

    /**
     * Définit les activités internationales en anglais de l'auteur.
     *
     * @param string $international_en Les activités internationales en anglais.
     */
    public function setInternationalEn(?string $international_en): void
    {
        $this->international_en = $international_en;
    }

    /**
     * Obtient les enseignements en anglais de l'auteur.
     *
     * @return string|null Les enseignements en anglais ou null si non défini.
     */
    public function getEnseignementsEn(): ?string
    {
        return $this->enseignements_en;
    }

    /**
     * Définit les enseignements en anglais de l'auteur.
     *
     * @param string $enseignements_en Les enseignements en anglais.
     */
    public function setEnseignementsEn(?string $enseignements_en): void
    {
        $this->enseignements_en = $enseignements_en;
    }

    /**
     * Obtient les responsabilités fonctionnelles en anglais de l'auteur.
     *
     * @return string|null Les responsabilités fonctionnelles en anglais ou null si non défini.
     */
    public function getResponsabiliteFonctionEn(): ?string
    {
        return $this->responsabiliteFonction_en;
    }

    /**
     * Définit les responsabilités fonctionnelles en anglais de l'auteur.
     *
     * @param string $responsabiliteFonction_en Les responsabilités fonctionnelles en anglais.
     */
    public function setResponsabiliteFonctionEn(?string $responsabiliteFonction_en): void
    {
        $this->responsabiliteFonction_en = $responsabiliteFonction_en;
    }

    /**
     * Définit les rôles de l'utilisateur.
     *
     * @param array $roles Les rôles de l'utilisateur.
     *
     * @throws JsonException En cas d'erreur lors de l'encodage JSON.
     */
    public function setRoles(array $roles): void
    {
        $this->roles = json_encode($roles, JSON_THROW_ON_ERROR);
    }

    /**
     * Obtient les rôles de l'utilisateur.
     *
     * @return array Les rôles de l'utilisateur.
     */
    public function getRoles(): array
    {
        $roles = json_decode($this->roles);

        // Afin d'être sûr qu'un user a toujours au moins 1 rôle
        if (empty($roles)) {
            $roles[] = 'ROLE_UTILISATEUR';
        }

        // recopier les valeurs dans les clés du tableau $roles
        return array_unique($roles);
    }

    /**
     * Obtient le sel utilisé pour encoder le mot de passe.
     */
    public function getSalt(): void
    {
        // TODO: Implement getSalt() method.
    }

    /**
     * Efface les informations sensibles de l'utilisateur.
     */
    public function eraseCredentials(): void
    {
        // TODO: Implement eraseCredentials() method.
    }

    /**
     * Obtient les listes de diffusion auxquelles l'utilisateur appartient.
     *
     * @return Collection<int, MailingList> Une collection de listes de diffusion.
     */
    public function getMailingLists(): Collection
    {
        return $this->mailingLists;
    }

    /**
     * Ajoute une liste de diffusion à l'utilisateur.
     *
     * @param MailingList $mailingList La liste de diffusion à ajouter.
     *
     * @return self L'instance actuelle pour permettre l'enchaînement.
     */
    public function addMailingList(MailingList $mailingList): static
    {
        if (!$this->mailingLists->contains($mailingList)) {
            $this->mailingLists->add($mailingList);
            $mailingList->addMembreCresticId($this);
        }

        return $this;
    }

    /**
     * Retire une liste de diffusion de l'utilisateur.
     *
     * @param MailingList $mailingList La liste de diffusion à retirer.
     *
     * @return self L'instance actuelle pour permettre l'enchaînement.
     */
    public function removeMailingList(MailingList $mailingList): static
    {
        if ($this->mailingLists->removeElement($mailingList)) {
            $mailingList->removeMembreCresticId($this);
        }

        return $this;
    }
}
