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
use App\Entity\MembresCrestic;

/**
 * Cette classe définit les écouteurs d'événements pour les entités dans l'application.
 */
class EntityListener
{
    private bool $option = false;

    public function __construct(
        private readonly MailerService $mailerService,
        private readonly EntityManagerInterface $entityManager,
    ) {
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
                $this->mailerService->Mailer_sent(
                    sprintf('DEL %s %s', $mailingList->getNomlist(), $entity->getEmail()),
                    sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist())
                );
            }
        }

        if ($entity instanceof EquipesHasMembres) {
            $membre = $entity->getMembreCrestic();
            $equipe = $entity->getEquipe();
            if ($membre !== null && $equipe !== null && !in_array($membre->getStatus(), ['ING', 'ING-R', 'TECH', 'ADM', 'IR'], true) && !$membre->getAncienMembresCrestic()) {
                $mailresult = $this->selectMailByMembreCrestic($membre->getStatus(), (string) $equipe->getNom());
                $this->delMailingList($mailresult, $membre, $this->entityManager);

                if (!$this->option) {
                    $this->mailerService->Mailer_sent(
                        sprintf('DEL %s %s', $mailresult, $membre->getEmail()),
                        sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $membre->getEmail(), $mailresult)
                    );
                }
            }
        }
    }

    /**
     * Action exécutée après la suppression d'une entité.
     * Cette méthode supprime les listes de diffusion vides.
     */
    public function postRemove(PostRemoveEventArgs $postRemoveEventArgs): void
    {
        $this->delMailinglistEmpty($this->entityManager);
    }

    /**
     * Action exécutée après la création d'une nouvelle entité.
     * Cette méthode envoie un e-mail pour notifier l'ajout d'un nouvel utilisateur.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function postPersist(mixed $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof MembresCrestic && !$entity->getAncienMembresCrestic()) {
            $status = $entity->getStatus();
            $mailresult = $this->selectMailByMembreCrestic($status, '');

            $this->setMailingList($mailresult, $entity, $this->entityManager);

            if ($entity->getHdr() || in_array($entity->getStatus(), ['PR', 'PU-PH'], true)) {
                $this->setMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);

                $this->mailerService->Mailer_sent(
                    ' ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                    sprintf("Ajout de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                );
            }

            $this->mailerService->Mailer_sent(
                sprintf('ADD %s %s', $mailresult, $entity->getEmail()),
                sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailresult)
            );
        }

        if ($entity instanceof EquipesHasMembres) {
            $membre = $entity->getMembreCrestic();
            $equipe = $entity->getEquipe();
            if ($membre !== null && $equipe !== null && !in_array($membre->getStatus(), ['ING', 'ING-R', 'TECH', 'ADM', 'IR'], true)) {
                $mailresult = $this->selectMailByMembreCrestic($membre->getStatus(), (string) $equipe->getNom());
                $maildelete = $this->selectMailByMembreCrestic($membre->getStatus(), '');

                $this->setMailingList($mailresult, $membre, $this->entityManager);
                $this->mailerService->Mailer_sent(
                    sprintf('ADD %s %s', $mailresult, $membre->getEmail()),
                    sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $membre->getUsername(), $mailresult)
                );

                $this->delMailingList($maildelete, $membre, $this->entityManager);

                $firstequipes = $this->searchByEquipebyMembre($membre, $this->entityManager);

                if (count($firstequipes) === 1) {
                    $this->mailerService->Mailer_sent(
                        sprintf('DEL %s %s', $maildelete, $membre->getEmail()),
                        sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $membre->getUsername(), $mailresult)
                    );
                }
            }
        }
    }

    /**
     * Action exécutée après la mise à jour d'une entité.
     * Cette méthode envoie un e-mail pour notifier les modifications apportées à un utilisateur.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function postUpdate(PostUpdateEventArgs $postUpdateEventArgs): void
    {
        $entity = $postUpdateEventArgs->getObject();

        if ($entity instanceof MembresCrestic) {
            $mailingLists = $entity->getMailingLists();
            $changeset = $this->entityManager->getUnitOfWork()->getEntityChangeSet($entity);

            if (array_key_exists('email', $changeset) && !$entity->getAncienMembresCrestic()) {
                foreach ($mailingLists as $mailingList) {
                    $this->mailerService->Mailer_sent(
                        sprintf('DEL %s %s', $mailingList->getNomlist(), $changeset['email'][0]),
                        sprintf("Modification d'email de l'utilisateur %s suppresion de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist())
                    );

                    $this->mailerService->Mailer_sent(
                        sprintf('ADD %s %s', $mailingList->getNomlist(), $changeset['email'][1]),
                        sprintf("Modification d'email de l'utilisateur %s ajout de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist())
                    );
                }
            }

            if (array_key_exists('status', $changeset) && !$entity->getAncienMembresCrestic()) {
                $equipesMembre = $this->searchByEquipebyMembre($entity, $this->entityManager);
                $status = $entity->getStatus();
                $oldstatus = $changeset['status'][0];

                if (in_array($changeset['status'][1], ['PR', 'PU-PH'], true) && !in_array($changeset['status'][0], ['PR', 'PU-PH'], true) && !$entity->getHdr()) {
                    $this->setMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);
                    $this->mailerService->Mailer_sent(
                        'ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                        sprintf("Ajout de l'utilisateur %s dans la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                    );
                }

                if (in_array($changeset['status'][0], ['PR', 'PU-PH'], true) && !in_array($changeset['status'][1], ['PR', 'PU-PH'], true) && !$entity->getHdr()) {
                    $this->delMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);
                    $this->mailerService->Mailer_sent(
                        'DEL crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                        sprintf("Suppresion de l'utilisateur %s dans la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                    );
                }

                if ($equipesMembre === []) {
                    $mailresult = $this->selectMailByMembreCrestic($status, '');
                    $oldmailresult = $this->selectMailByMembreCrestic($oldstatus, '');

                    if ($oldmailresult !== $mailresult) {
                        $this->setMailingList($mailresult, $entity, $this->entityManager);
                        $this->mailerService->Mailer_sent(
                            sprintf('ADD %s %s', $mailresult, $entity->getEmail()),
                            sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailresult)
                        );

                        $this->delMailingList($oldmailresult, $entity, $this->entityManager);
                        $this->mailerService->Mailer_sent(
                            sprintf('DEL %s %s', $oldmailresult, $entity->getEmail()),
                            sprintf("Suppresion de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $oldmailresult)
                        );
                    }
                } else {
                    $count = 0;

                    foreach ($equipesMembre as $equipe) {
                        $mailresult = $this->selectMailByMembreCrestic($status, $equipe->getEquipe()?->getNom() ?? '');
                        $oldmailresult = $this->selectMailByMembreCrestic($oldstatus, $equipe->getEquipe()?->getNom() ?? '');

                        if ($oldmailresult !== $mailresult) {
                            ++$count;

                            if (!in_array($changeset['status'][1], ['ING', 'ING-R', 'TECH', 'ADM', 'IR'], true)) {
                                $this->getMessage($oldmailresult, $entity, $mailresult);
                            } elseif ($count < 2) {
                                $this->getMessage($oldmailresult, $entity, $mailresult);
                            }
                        }
                    }
                }
            }

            if (array_key_exists('hdr', $changeset) && !$entity->getAncienMembresCrestic()) {
                if ($changeset['hdr'][1] && !$changeset['hdr'][0] && !in_array($entity->getStatus(), ['PR', 'PU-PH'], true)) {
                    $this->setMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);
                    $this->mailerService->Mailer_sent(
                        'ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                        sprintf("Ajout de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                    );
                }

                if ($changeset['hdr'][0] && !$changeset['hdr'][1] && !in_array($entity->getStatus(), ['PR', 'PU-PH'], true)) {
                    $this->delMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);
                    $this->mailerService->Mailer_sent(
                        'DEL crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                        sprintf("Suppression de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                    );
                }
            }

            if (array_key_exists('hdr', $changeset) && array_key_exists('status', $changeset) && !$entity->getAncienMembresCrestic()) {
                if ($changeset['hdr'][1] && in_array($changeset['status'][1], ['PR', 'PU-PH'], true)) {
                    $this->setMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);
                    $this->mailerService->Mailer_sent(
                        'ADD crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                        sprintf("Ajout de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                    );
                }

                if (!$changeset['hdr'][1] && !in_array($changeset['status'][1], ['PR', 'PU-PH'], true)) {
                    $this->delMailingList('crestic.hdr@univ-reims.fr', $entity, $this->entityManager);
                    $this->mailerService->Mailer_sent(
                        'DEL crestic.hdr@univ-reims.fr ' . $entity->getEmail(),
                        sprintf("Suppression de l'utilisateur %s de la mailinglist crestic.hdr@univ-reims.fr.", $entity->getUsername())
                    );
                }
            }

            if (array_key_exists('ancienMembresCrestic', $changeset)) {
                if ($changeset['ancienMembresCrestic'][1]) {
                    foreach ($mailingLists as $mailingList) {
                        $this->mailerService->Mailer_sent(
                            sprintf('DEL %s %s', $mailingList->getNomlist(), $entity->getEmail()),
                            sprintf("Suppression de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist())
                        );
                    }
                }

                if ($changeset['ancienMembresCrestic'][0]) {
                    foreach ($mailingLists as $mailingList) {
                        $this->mailerService->Mailer_sent(
                            sprintf('ADD %s %s', $mailingList->getNomlist(), $entity->getEmail()),
                            sprintf("Retour de l'utilisateur %s de la mailinglist %s.", $entity->getUsername(), $mailingList->getNomlist())
                        );
                    }
                }
            }
        }
    }

    /**
     * Supprime l'utilisateur des listes de diffusion précédentes, envoie une notification par e-mail.
     * Puis l'ajoute aux nouvelles listes de diffusion et envoie une autre notification.
     *
     * @throws TransportExceptionInterface En cas d'erreur lors de l'envoi de l'e-mail.
     */
    public function getMessage(string $oldmailresult, MembresCrestic $membresCrestic, string $mailresult): void
    {
        $this->delMailingList($oldmailresult, $membresCrestic, $this->entityManager);
        $this->mailerService->Mailer_sent(
            sprintf('DEL %s %s', $oldmailresult, $membresCrestic->getEmail()),
            sprintf("Suppression de l'utilisateur %s de la mailinglist  %s.", $membresCrestic->getUsername(), $oldmailresult)
        );

        $this->setMailingList($mailresult, $membresCrestic, $this->entityManager);
        $this->mailerService->Mailer_sent(
            sprintf('ADD %s %s', $mailresult, $membresCrestic->getEmail()),
            sprintf("Ajout de l'utilisateur %s de la mailinglist %s.", $membresCrestic->getUsername(), $mailresult)
        );
    }

    /**
     * Ajoute un utilisateur à une liste de diffusion spécifiée par son nom.
     * Si la liste de diffusion n'existe pas, elle est créée.
     */
    public function setMailingList(string $nomlist, mixed $entity, EntityManagerInterface $entityManager): void
    {
        $mailingList = $entityManager->getRepository(MailingList::class)->findOneBy(['nomlist' => $nomlist]);

        if ($mailingList === null) {
            $mailingList = new MailingList();
            $mailingList->setNomlist($nomlist);
            $entityManager->persist($mailingList);
        }

        $mailingList->addMembreCresticId($entity);
        $entityManager->flush();
    }

    /**
     * Recherche les équipes associées à un membre Crestic.
     *
     * @return EquipesHasMembres[]
     */
    public function searchByEquipebyMembre(MembresCrestic $membresCrestic, EntityManagerInterface $entityManager): array
    {
        return $entityManager->getRepository(EquipesHasMembres::class)->findBy(['membreCrestic' => $membresCrestic]);
    }

    /**
     * Supprime un utilisateur d'une liste de diffusion.
     */
    public function delMailingList(string $nomlist, mixed $entity, EntityManagerInterface $entityManager): void
    {
        $mailingList = $entityManager->getRepository(MailingList::class)->findOneBy(['nomlist' => $nomlist]);

        if ($mailingList !== null) {
            $mailingList->removeMembreCresticId($entity);
            $entityManager->flush();

            $this->delMailinglistEmpty($entityManager);
        }
    }

    /**
     * Supprime toutes les associations d'un membre Crestic avec des équipes.
     */
    public function delEquipeHasMembre(MembresCrestic $membresCrestic, EntityManagerInterface $entityManager): void
    {
        $equipes = $entityManager->getRepository(EquipesHasMembres::class)->findBy(['membreCrestic' => $membresCrestic]);

        $this->option = true;

        foreach ($equipes as $equipe) {
            $entityManager->remove($equipe);
        }

        $this->option = false;

        if ($equipes !== []) {
            $entityManager->flush();
        }
    }

    /**
     * Supprime les listes de diffusion vides de la base de données.
     */
    public function delMailinglistEmpty(EntityManagerInterface $entityManager): void
    {
        $mailingLists = $entityManager->getRepository(MailingList::class)->findAll();
        $hasRemoved = false;

        foreach ($mailingLists as $mailingList) {
            if ($mailingList->getMembreCresticId()->isEmpty()) {
                $entityManager->remove($mailingList);
                $hasRemoved = true;
            }
        }

        if ($hasRemoved) {
            $entityManager->flush();
        }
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
        }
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
