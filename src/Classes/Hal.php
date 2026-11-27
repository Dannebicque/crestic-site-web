<?php

declare(strict_types=1);

namespace App\Classes;


use App\Entity\Departements;
use App\Entity\Equipes;
use App\Entity\MembresCrestic;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class Hal
{
    final public const STRUCTURE = 21189;

    private array $statsDepartement = [];

    private array $statsEquipe = [];

    private array $statsMembre = [];

    public function __construct(private readonly HttpClientInterface $httpClient)
    {
    }

    public function getHalMembre(MembresCrestic $membresCrestic): void
    {
        $idhal = $membresCrestic->getIdhal();
        if ($idhal === '' || $idhal === null) {
            return;
        }

        $response = $this->httpClient->request(
            'GET',
            'https://api.archives-ouvertes.fr/search/?q=authIdHal_s:' . urlencode($idhal) . '&wt=json&indent=true'
        );
        $response->toArray();
    }

    public function calculStatistiques(Departements $departements): void
    {
        $deptId = $departements->getId();
        $this->statsDepartement[$deptId] = [
            'membre' => 0,
            'total' => 0,
            'total2016' => 0,
        ];
        $dateFin = date('Y');

        // Lancer toutes les requêtes HAL en parallèle avant de lire les réponses
        $pending = [];
        /** @var MembresCrestic $membre */
        foreach ($departements->getMembres() as $membre) {
            $idhal = $membre->getIdhal();
            if ($idhal !== null && $idhal !== '') {
                $encodedIdHal = urlencode($idhal);
                $pending[] = [
                    'membre' => $membre,
                    'total' => $this->httpClient->request(
                        'GET',
                        'https://api.archives-ouvertes.fr/search/?q=structId_i:' . self::STRUCTURE . ' AND authIdHal_s:' . $encodedIdHal . '&wt=json&rows=0'
                    ),
                    'total2016' => $this->httpClient->request(
                        'GET',
                        'https://api.archives-ouvertes.fr/search/?q=structId_i:' . self::STRUCTURE . ' AND authIdHal_s:' . $encodedIdHal . '&wt=json&rows=0&fq=producedDateY_i:[2016 TO ' . $dateFin . ']'
                    ),
                ];
            }
        }

        foreach ($pending as $item) {
            /** @var MembresCrestic $membre */
            $membre = $item['membre'];
            try {
                $content = $item['total']->toArray();
                $content2 = $item['total2016']->toArray();
            } catch (\Throwable) {
                continue;
            }

            $totalCount = (int) ($content['response']['numFound'] ?? 0);
            $total2016Count = (int) ($content2['response']['numFound'] ?? 0);

            $this->statsMembre[$membre->getId()] = [
                'membre' => $membre,
                'total' => $totalCount,
                'total2016' => $total2016Count,
            ];

            ++$this->statsDepartement[$deptId]['membre'];
            $this->statsDepartement[$deptId]['total'] += $totalCount;
            $this->statsDepartement[$deptId]['total2016'] += $total2016Count;

            foreach ($membre->getEquipesHasMembres() as $equipesHasMembre) {
                $equipe = $equipesHasMembre->getEquipe();
                if ($equipe === null) {
                    continue;
                }

                $equipeId = $equipe->getId();
                if (!array_key_exists($equipeId, $this->statsEquipe)) {
                    $this->statsEquipe[$equipeId] = [
                        'equipe' => $equipe,
                        'membre' => 0,
                        'total' => 0,
                        'total2016' => 0,
                    ];
                }

                ++$this->statsEquipe[$equipeId]['membre'];
                $this->statsEquipe[$equipeId]['total'] += $totalCount;
                $this->statsEquipe[$equipeId]['total2016'] += $total2016Count;
            }
        }
    }

    public function getStatsDepartement(): array
    {
        return $this->statsDepartement;
    }

    public function getStatsEquipe(): array
    {
        return $this->statsEquipe;
    }

    public function getStatsMembre(): array
    {
        return $this->statsMembre;
    }
}
