<?php

declare(strict_types=1);

namespace App\Twig;

use App\Classes\Configuration;
use Symfony\Component\Routing\RouterInterface;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Class AppExtension.
 */
class AppExtension
{
    public function __construct(private readonly RouterInterface $router, protected Configuration $config)
    {
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'formatFichier')]
    public function formatFichier(string $fichier): string
    {
        //récupération de l'extension

        $ext = pathinfo($fichier, PATHINFO_EXTENSION);
        return strtolower($ext);
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'tel_format')]
    public function telFormat($number): string
    {
        $cleaned = str_replace(['.', '-', ' '], '', (string) $number);

        return \strlen($cleaned) === 10 ? trim(chunk_split($cleaned, 2, ' ')) : (string) $number;
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'moisfr')]
    public function moisfr(string|int $date): string
    {
        $mois = ['01' => 'Jan',
            '02' => 'Fév',
            '03' => 'Mar',
            '04' => 'Avr',
            '05' => 'Mai',
            '06' => 'Jui',
            '07' => 'Jui',
            '08' => 'Aoû',
            '09' => 'Sep',
            '10' => 'Oct',
            '11' => 'Nov',
            '12' => 'Déc'];
        $key = str_pad((string) $date, 2, '0', STR_PAD_LEFT);

        return $mois[$key] ?? (string) $date;
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'linkMembre')]
    public function linkMembre($obj): string
    {
        if ($obj !== null) {
            return '<a href="' . $this->router->generate('public_membres_profil',
                    ['slug' => $obj->getSlug()]) . '" target="_blank" title = "Profil de ' . $obj->getDisplay() . '">' . $obj->getDisplay() . '</a>';
        }

        return ' - ';
    }

    #[\Twig\Attribute\AsTwigFilter(name: 'statut_long')]
    public function statutLong(?string $status): string
    {
        if ($status === null || $status === '') {
            return '';
        }

        $status = strtoupper(trim($status));

        $mapping = [
            'PR' => 'Professeur des Universités',
            'PR-EM' => 'Professeur Émérite',
            'MCF' => 'Maître de Conférences',
            'MCF-HDR' => 'Maître de Conférences (HDR)',
            'MCU-PH' => 'Maître de Conférences - Praticien Hospitalier',
            'MCU-PH HDR' => 'Maître de Conférences - Praticien Hospitalier (HDR)',
            'PUPH' => 'Professeur des Universités - Praticien Hospitalier',
            'IE' => "Ingénieur d'Études",
            'IR' => 'Ingénieur de Recherche',
            'AI' => 'Assistant Ingénieur',
            'ATER' => "Attaché Temporaire d'Enseignement et de Recherche",
            'DOC' => 'Doctorant',
            'DOCTORANT' => 'Doctorant',
            'POSTDOC' => 'Post-doctorant',
            'ADM' => 'Administratif',
            'TEC' => 'Technicien',
            'T' => 'Technicien',
            'ADT' => 'Adjoint Technique',
            'PH' => 'Praticien Hospitalier',
        ];

        return $mapping[$status] ?? $status;
    }

    public function setConfig(Configuration $configuration): void
    {
        $this->config = $configuration;
    }

    #[\Twig\Attribute\AsTwigFunction(name: 'settings')]
    public function getSetting($name): string
    {
        return $this->config->get($name);
    }
}
