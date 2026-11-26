<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Entity\EquipesHasMembres;
use App\Entity\MailingList;
use App\Services\Mailer\MailerService;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Event\PostRemoveEventArgs;
use Doctrine\ORM\Event\PreRemoveEventArgs;
use Doctrine\ORM\Event\PostUpdateEventArgs;
use InvalidArgumentException;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use App\Entity\MembresCrestic;

/**
 * Cette classe définit les écouteurs d'événements pour les entités dans l'application.
 */
class EntityListener
{


    private bool $option = false;

    /**
     * Constructeur de la classe EntityListener.
     *
     * @param MailerInterface $mailer L'interface de messagerie utilisée pour envoyer des emails.
     * @param EntityManagerInterface $entityManager L'interface du gestionnaire d'entités pour interagir avec la base de données.
     */
    public function __construct(private readonly MailerInterface $mailer, private readonly EntityManagerInterface $entityManager)
    {
    }

    /**
     * Action exécutée avant la suppression d'une entité.
     * Cette méthode envoie un e-mail pour notifier la suppression d'un utilisateur.
     *
     * @param PreRemoveEventArgs $preRemoveEventArgs Les arguments de l'événement de suppression.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function preRemove(PreRemoveEventArgs $preRemoveEventArgs): void
    {
        $entity = $preRemoveEventArgs->getObject();

        if ($entity instanceof MembresCrestic && !$entity->getAncienMembresCrestic()) {
            // Récupérer les listes de diffusion auxquelles l'utilisateur est inscrit
            $mailingLists = $entity->getMailingLists();

            // Autres actions de nettoyage ou de gestion liées à la suppression de l'utilisateur
            $this->delEquipeHasMembre($entity, $this->entityManager);

            // Désinscrire l'utilisateur de chaque liste de diffusion et envoyer un e-mail de notification
            foreach ($mailingLists as $mailingList) {
                $message = new MailerService($this->mailer);
                $message->Mailer_sent(sprintf('DEL %s %s', $mailingList->getNomlist(), $entity->getEmail()), sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist()));
             }
        }

        if ($entity instanceof EquipesHasMembres && !in_array($entity->getMembreCrestic()->getStatus(), ["ING", "ING-R", "TECH", "ADM", "IR"]) && !$entity->getMembreCrestic()->getAncienMembresCrestic()) {
            // Récupérer les informations sur l'équipe et le membre associé
            $equipe = $entity->getEquipe();
            $membre = $entity->getMembreCrestic();

            // Effectuer des actions spécifiques liées à la suppression d'une relation entre équipe et membre
            $mailresult = $this->selectMailByMembreCrestic($membre->getStatus(), $equipe->getNom());
            $this->delMailingList($mailresult, $membre, $this->entityManager);

            if (!$this->option) {
                $message = new MailerService($this->mailer);
                $message->Mailer_sent(sprintf('DEL %s %s', $mailresult, $membre->getEmail()), sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $membre->getEmail(), $mailresult));
            }
        }
    }

    /**
     * Action exécutée avant la suppression d'une entité.
     * Cette méthode supprime les listes de diffusion vides.
     *
     * @param PostRemoveEventArgs $postRemoveEventArgs Les arguments de l'événement de pré-suppression.
     */
    public function postRemove(PostRemoveEventArgs $postRemoveEventArgs):void
    {
        $this->delMailinglistEmpty($this->entityManager);
    }

    /**
     * Action exécutée après la création d'une nouvelle entité.
     * Cette méthode envoie un e-mail pour notifier l'ajout d'un nouvel utilisateur.
     *
     * @param mixed $args Les arguments de l'événement de création.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function postPersist(mixed $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof MembresCrestic && !$entity->getAncienMembresCrestic()) {
            // Récupérer le statut et les informations de mailing associées au membre
            $status = $entity->getStatus();
            $mailresult = $this->selectMailByMembreCrestic($status, "");

            // Ajouter le membre aux listes de diffusion correspondantes et envoyer un e-mail de notification
            $this->setMailingList($mailresult, $entity, $this->entityManager);

            //  Vérifie si le membre est HDR
            if ($entity->getHdr() || in_array($entity->getStatus(), ["PR", "PU-PH"], true))
            {
                $this->setMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);

                $message2 = new MailerService($this->mailer);
                $message2->Mailer_sent(' ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Ajout de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));
            }

            $message1 = new MailerService($this->mailer);
            $message1->Mailer_sent(sprintf('ADD %s %s', $mailresult, $entity->getEmail()), sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailresult));
        }

        if ($entity instanceof EquipesHasMembres && !in_array($entity->getMembreCrestic()->getStatus(), ["ING", "ING-R", "TECH", "ADM", "IR"])) {
            // Récupérer les informations sur l'équipe et le membre associé
             $equipe = $entity->getEquipe();
             $membre = $entity->getMembreCrestic();

             // Mettre à jour les listes de diffusion pour l'équipe et l'utilisateur associés
            $mailresult = $this->selectMailByMembreCrestic($membre->getStatus(), $equipe->getNom());
            $maildelete = $this->selectMailByMembreCrestic($membre->getStatus(), "");

            $this->setMailingList($mailresult, $membre, $this->entityManager);
            $message1 = new MailerService($this->mailer);
            $message1->Mailer_sent(sprintf('ADD %s %s', $mailresult, $membre->getEmail()), sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $membre->getUsername(), $mailresult));

            $this->delMailingList($maildelete, $membre, $this->entityManager);

            $firstequipes = $this->searchByEquipebyMembre($membre, $this->entityManager);

            if (count($firstequipes) == 1) {
                $message1 = new MailerService($this->mailer);
                $message1->Mailer_sent(sprintf('DEL %s %s', $maildelete, $membre->getEmail()), sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $membre->getUsername(), $mailresult));
            }
        }
    }

    /**
     * Action exécutée après la mise à jour d'une entité.
     * Cette méthode envoie un e-mail pour notifier les modifications apportées à un utilisateur.
     *
     * @param PostUpdateEventArgs $postUpdateEventArgs Les arguments de l'événement de mise à jour.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function postUpdate(PostUpdateEventArgs $postUpdateEventArgs): void
    {
        $entity = $postUpdateEventArgs->getObject();

        if ($entity instanceof MembresCrestic) {
            // Récupérer les listes de diffusion auxquelles l'utilisateur est inscrit
            $mailingLists = $entity->getMailingLists();

            // Récupérer les modifications apportées à l'utilisateur
            $changeset = $this->entityManager->getUnitOfWork()->getEntityChangeSet($entity);

            if (array_key_exists('email', $changeset) && !$entity->getAncienMembresCrestic()) {
                // Si l'e-mail de l'utilisateur a été modifié, envoyer des notifications aux listes de diffusion concernées
                foreach ($mailingLists as $mailingList) {
                    $message = new MailerService($this->mailer);
                    $message->Mailer_sent(sprintf('DEL %s %s', $mailingList->getNomlist(), $changeset['email'][0]), sprintf("Modification d'email de l'utilisateur %s suppresion de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist()));

                    $message2 = new MailerService($this->mailer);
                    $message2->Mailer_sent(sprintf('ADD %s %s', $mailingList->getNomlist(), $changeset['email'][1]), sprintf("Modification d'email de l'utilisateur %s ajout de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist()));
                }
            }

            if (array_key_exists('status', $changeset) && !$entity->getAncienMembresCrestic()) {
                // Si le statut de l'utilisateur a été modifié, mettre à jour les listes de diffusion en conséquence
                $boolequipe = $this->searchByEquipebyMembre($entity, $this->entityManager);
                $status = $entity->getStatus();
                $oldstatus = $changeset['status'][0];

                if (in_array($changeset['status'][1], ["PR", "PU-PH"]) && !in_array($changeset['status'][0], ["PR", "PU-PH"]) && !$entity->getHdr()) {
                    $this->setMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);
                    $message1 = new MailerService($this->mailer);
                    $message1->Mailer_sent('ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Ajout de l'utilisateur %s dans la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));

                }

                if (in_array($changeset['status'][0], ["PR", "PU-PH"]) && !in_array($changeset['status'][1], ["PR", "PU-PH"]) && !$entity->getHdr()) {
                    $this->delMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);
                    $message1 = new MailerService($this->mailer);
                    $message1->Mailer_sent('DEL crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Suppresion de l'utilisateur %s dans la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));
                }

                if ($boolequipe == "") {
                    $mailresult = $this->selectMailByMembreCrestic($status, "");
                    $oldmailresult = $this->selectMailByMembreCrestic($oldstatus, "");

                    if ($oldmailresult !== $mailresult) {
                        $this->setMailingList($mailresult, $entity, $this->entityManager);
                        $message = new MailerService($this->mailer);
                        $message->Mailer_sent(sprintf('ADD %s %s', $mailresult, $entity->getEmail()), sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailresult));

                        $this->delMailingList($oldmailresult, $entity, $this->entityManager);
                        $message = new MailerService($this->mailer);
                        $message->Mailer_sent(sprintf('DEL %s %s', $oldmailresult, $entity->getEmail()), sprintf("Suppresion de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $oldmailresult));
                    }
                } else {
                    $count = 0;

                    foreach ($boolequipe as $equipe) {
                        $mailresult = $this->selectMailByMembreCrestic($status, $equipe->getEquipe()?->getNom() ?? "");
                        $oldmailresult = $this->selectMailByMembreCrestic($oldstatus, $equipe->getEquipe()?->getNom() ?? "");

                        if ($oldmailresult !== $mailresult) {
                            $count += 1;

                            if (!in_array($changeset['status'][1], ["ING", "ING-R", "TECH", "ADM", "IR"])) {
                                $this->getMessage($oldmailresult, $entity, $mailresult);
                            } elseif (in_array($changeset['status'][1], ["ING", "ING-R", "TECH", "ADM", "IR"]) && $count < 2) {
                                $this->getMessage($oldmailresult, $entity, $mailresult);
                            }
                        }
                    }
                }
            }

            if (array_key_exists('hdr', $changeset) && !$entity->getAncienMembresCrestic()) {
                if ($changeset['hdr'][1] && !$changeset['hdr'][0] && !in_array($entity->getStatus(), ["PR", "PU-PH"], true)) {
                    $this->setMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);
                    $message = new MailerService($this->mailer);
                    $message->Mailer_sent('ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Ajout de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));
                }

                if ($changeset['hdr'][0] && !$changeset['hdr'][1] && !in_array($entity->getStatus(), ["PR", "PU-PH"], true)) {
                    $this->delMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);
                    $message = new MailerService($this->mailer);
                    $message->Mailer_sent('DEL crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Suppression de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));
                }
            }

            if (array_key_exists('hdr', $changeset) && array_key_exists('status', $changeset) && !$entity->getAncienMembresCrestic()) {
                // gestion de la double ajout ou suppression de HDR
                if ($changeset['hdr'][1] && in_array($changeset['status'][1], ["PR", "PU-PH"])) {
                    $this->setMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);
                    $message = new MailerService($this->mailer);
                    $message->Mailer_sent('ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Ajout de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));
                }

                if (!$changeset['hdr'][1] && !in_array($changeset['status'][1], ["PR", "PU-PH"])) {
                    $this->delMailingList("crestic.hdr@univ-reims.fr", $entity, $this->entityManager);
                    $message = new MailerService($this->mailer);
                    $message->Mailer_sent('DEL crestic.hdr@univ-reims.fr ' . $entity->getEmail(), sprintf("Suppression de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername()));
                }
            }

            if (array_key_exists('ancienMembresCrestic', $changeset)) {
                if ($changeset['ancienMembresCrestic'][1]) {
                    foreach ($mailingLists as $mailingList) {
                        $message = new MailerService($this->mailer);
                        $message->Mailer_sent(sprintf('DEL %s %s', $mailingList->getNomlist(), $entity->getEmail()), sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist()));
                    }
                }

                if ($changeset['ancienMembresCrestic'][0]) {
                    foreach ($mailingLists as $mailingList) {
                        $message = new MailerService($this->mailer);
                        $message->Mailer_sent(sprintf('ADD %s %s', $mailingList->getNomlist(), $entity->getEmail()), sprintf("Retour de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist()));
                    }
                }
            }
        }
    }

    /**
     * Supprime l'utilisateur des listes de diffusion précédentes, envoie une notification par e-mail.
     * Puis l'ajoute aux nouvelles listes de diffusion et envoie une autre notification.
     *
     * @param string $oldmailresult L'ancien nom de la liste de diffusion.
     * @param MembresCrestic $membresCrestic L'entité de membre à manipuler.
     * @param string $mailresult Le nouveau nom de la liste de diffusion.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function getMessage(string $oldmailresult, MembresCrestic $membresCrestic, string $mailresult): void
    {
        $this->delMailingList($oldmailresult, $membresCrestic, $this->entityManager);
        $message = new MailerService($this->mailer);
        $message->Mailer_sent(sprintf('DEL %s %s', $oldmailresult, $membresCrestic->getEmail()), sprintf("Suppression de l'utilisateur %s de la mailinglist  %s.", $membresCrestic->getUsername(), $oldmailresult));

        $this->setMailingList($mailresult, $membresCrestic, $this->entityManager);
        $message = new MailerService($this->mailer);
        $message->Mailer_sent(sprintf('ADD %s %s', $mailresult, $membresCrestic->getEmail()), sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $membresCrestic->getUsername(), $mailresult));
    }

    /**
     * Fonction utilisée pour gérer les listes de diffusion des utilisateurs.
     *
     * Cette méthode ajoute un utilisateur à une liste de diffusion spécifiée par son nom.
     * Si la liste de diffusion n'existe pas, elle est créée.
     *
     * @param string $nomlist Le nom de la liste de diffusion.
     * @param mixed $entity L'entité à associer à la liste de diffusion.
     * @param EntityManagerInterface $entityManager L'interface du gestionnaire d'entités pour interagir avec la base de données.
     */
    public function setMailingList(string $nomlist, mixed $entity, EntityManagerInterface $entityManager ): void
    {
        // Rechercher la liste de diffusion par son nom
        $mailingList = $entityManager->getRepository(MailingList::class)->findOneBy(['nomlist' => $nomlist]);

        if (empty($mailingList)) {
            // Si la liste de diffusion n'existe pas, la créer
            $mailingList = new MailingList();
            $mailingList->setNomlist($nomlist);

            // Persiste explicitement l'entité MailingList
            $entityManager->persist($mailingList);
        }

        // Ajouter l'entité à la liste de diffusion
        $mailingList->addMembreCresticId($entity);

        // Persiste la liste de diffusion en base de données
        $entityManager->persist($mailingList);
        $entityManager->flush();
    }

    /**
     * Fonction utilisée pour rechercher les équipes associées à un membre Crestic en fonction de son statut.
     *
     * Cette méthode recherche les équipes auxquelles un membre Crestic est associé en fonction de son statut.
     * Elle retourne un tableau d'objets EquipesHasMembres ou une chaîne vide si aucune équipe n'est trouvée.
     *
     * @param MembresCrestic $membresCrestic L'entité MembresCrestic pour laquelle rechercher les équipes.
     * @param EntityManagerInterface $entityManager L'interface du gestionnaire d'entités pour interagir avec la base de données.
     *
     * @return array|string Un tableau d'objets EquipesHasMembres ou une chaîne vide.
     */
    public function searchByEquipebyMembre(MembresCrestic $membresCrestic, EntityManagerInterface $entityManager): array|string
    {
        // Rechercher les équipes associées au membre Crestic
        $equipes = $entityManager->getRepository(EquipesHasMembres::class)->findby(['membreCrestic' => $membresCrestic]);

        // Vérifier si des équipes ont été trouvées
        if (empty($equipes)) {
            return "";
        } else {
            return $equipes;
        }
    }

    /**
     * Fonction utilisée pour supprimer un utilisateur d'une liste de diffusion.
     *
     * Cette méthode recherche la liste de diffusion spécifiée par son nom, puis supprime l'entité associée à cette liste.
     * Les modifications sont ensuite persistées en base de données.
     *
     * @param string $nomlist Le nom de la liste de diffusion à modifier.
     * @param mixed $entity L'entité (utilisateur) à supprimer de la liste de diffusion.
     * @param EntityManagerInterface $entityManager L'interface du gestionnaire d'entités pour interagir avec la base de données.
     */
    public function delMailingList(string $nomlist, mixed $entity, EntityManagerInterface $entityManager): void
    {
        // Rechercher la liste de diffusion par son nom
        $mailingList = $entityManager->getRepository(MailingList::class)->findOneBy(['nomlist' => $nomlist]);

        if ($mailingList !== null) {
            // Supprimer l'entité de la liste de diffusion
            $mailingList->RemoveMembreCresticId($entity);

            // Persiste les modifications en base de données
            $entityManager->persist($mailingList);
            $entityManager->flush();

            $this->delMailinglistEmpty($entityManager);
        }
    }

    /**
     * Fonction utilisée pour supprimer toutes les associations d'un membre Crestic avec des équipes.
     *
     * Cette méthode recherche toutes les associations (EquipesHasMembres) d'un membre Crestic spécifié et les supprime de la base de données.
     *
     * @param MembresCrestic $membresCrestic L'entité MembresCrestic à traiter.
     * @param EntityManagerInterface $entityManager L'interface du gestionnaire d'entités pour interagir avec la base de données.
     */
    public function delEquipeHasMembre(MembresCrestic $membresCrestic, EntityManagerInterface $entityManager): void
    {
        // Rechercher toutes les associations d'équipes pour le membre Crestic spécifié
        $equipes = $entityManager->getRepository(EquipesHasMembres::class)->findBy(['membreCrestic' => $membresCrestic]);

        // Supprimer chaque association trouvée
        $this->option = true;

        foreach ($equipes as $equipe) {
            $entityManager->remove($equipe);
        }

        $this->option = false;

        // Persiste les suppressions en base de données
        $entityManager->flush();
    }

    /**
     * Supprime les listes de diffusion vides de la base de données.
     *
     * @param EntityManagerInterface $entityManager L'instance du gestionnaire d'entités.
     */
    public function delMailinglistEmpty(EntityManagerInterface $entityManager): void
    {
        // Récupérer le repository de l'entité MailingList
        $mailingLists = $entityManager->getRepository(MailingList::class)->findAll();

        foreach ($mailingLists as $mailingList) {
            // Vérifier si la liste de diffusion est vide
            if ($mailingList->getMembreCresticId()->isEmpty()) {
                // Supprimer la liste de diffusion vide
                $entityManager->remove($mailingList);
            }
        }

        // Appliquer les changements à la base de données
        $entityManager->flush();
    }

    /**
     * Sélectionne une adresse e-mail en fonction du statut et éventuellement de l'équipe d'un membre Crestic.
     *
     * Cette méthode retourne une adresse e-mail correspondant au statut et, le cas échéant, à l'équipe spécifiée.
     * Si l'équipe est vide (""), elle sélectionne une adresse générique en fonction du statut.
     * Si une équipe est spécifiée, elle utilise l'équipe pour composer une adresse e-mail spécifique au statut et à l'équipe.
     *
     * @param string|null $status Le statut du membre Crestic (ex: "PR", "MCF", "Assoc", etc.).
     * @param string $equipe Le nom de l'équipe (peut être vide si non applicable).
     *
     * @return string L'adresse e-mail correspondante au statut et à l'équipe spécifiée.
     *
     */
    public function selectMailByMembreCrestic(?string $status, string $equipe): string
    {
        if (in_array($status, [null, '', '0'], true)) {
            // Adresse générique pour équipe non spécifiée
            return "crestic.divers@univ-reims.fr";
        }

        if ($equipe === "") {
            return match ($status) {
                "PR", "PU-PH" => "crestic.prof@univ-reims.fr",
                "MCF", "MCU-PH", "PAST" => "crestic.mcf@univ-reims.fr",
                "Assoc" => "crestic.assoc@univ-reims.fr",
                "ING", "ING-R", "TECH", "ADM", "IR" => "crestic.biatss@univ-reims.fr",
                "P-DOC", "ATER", "ING-C" => "crestic.contract@univ-reims.fr",
                "DOC", "DOCH" => "crestic.doc@univ-reims.fr",
                default => throw new InvalidArgumentException('Statut non reconnu, équipe nulle : ' . $status),
            };
        } else {
            // Utilisation de l'équipe pour composer une adresse e-mail spécifique au statut et à l'équipe
            $equipe = strtolower($equipe);

            return match ($status) {
                "PR", "PU-PH" => sprintf('crestic.%s.prof@univ-reims.fr', $equipe),
                "MCF", "MCU-PH", "PAST" => sprintf('crestic.%s.mcf@univ-reims.fr', $equipe),
                "Assoc" => sprintf('crestic.%s.assoc@univ-reims.fr', $equipe),
                "ING", "ING-R", "TECH", "ADM", "IR" => "crestic.biatss@univ-reims.fr",
                "P-DOC", "ATER", "ING-C" => sprintf('crestic.%s.contract@univ-reims.fr', $equipe),
                "DOC", "DOCH" => sprintf('crestic.%s.doc@univ-reims.fr', $equipe),
                default => throw new InvalidArgumentException('Statut non reconnu : ' . $status),
            };
        }
    }
}
