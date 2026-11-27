<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Classes\MyExcelWriter;
use App\Repository\MembresCresticRepository;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;

class MembresCresticExportController extends AbstractController
{

    public function __construct(private readonly \App\Repository\MembresCresticRepository $membresCresticRepository, private readonly \App\Classes\MyExcelWriter $myExcelWriter)
    {
    }

    #[Route('/admin/membres/crestic/export', name: 'admin_membres_crestic_export')]
    public function exportMembresCrestic(): StreamedResponse
    {
        $this->myExcelWriter->createSheet('Membres Crestic');
        /*Nom ; Prénom ; Status ; HDR ; Equipe ; idHal ; dateDépart ; ancienMembreCrestic ; email */
        $this->myExcelWriter->writeCellName('A1', 'Nom');
        $this->myExcelWriter->writeCellName('B1', 'Prénom');
        $this->myExcelWriter->writeCellName('C1', 'Status');
        $this->myExcelWriter->writeCellName('D1', 'HDR');
        $this->myExcelWriter->writeCellName('E1', 'Equipe');
        $this->myExcelWriter->writeCellName('F1', 'idHal');
        $this->myExcelWriter->writeCellName('G1', 'dateDépart');
        $this->myExcelWriter->writeCellName('H1', 'ancienMembreCrestic');
        $this->myExcelWriter->writeCellName('I1', 'email');

        $membres = $this->membresCresticRepository->findAllMembres();
        $row = 2;
        foreach ($membres as $membre) {
            if ($membre->getEquipesHasMembres()->count() > 0) {
                $equipes = $membre->getEquipesHasMembres();
                foreach ($equipes as $equipe) {
                    $this->myExcelWriter->writeCellName('A' . $row, $membre->getNom());
                    $this->myExcelWriter->writeCellName('B' . $row, $membre->getPrenom());
                    $this->myExcelWriter->writeCellName('C' . $row, $membre->getStatus());
                    $this->myExcelWriter->writeCellName('D' . $row, ($membre->getHdr() === true || $membre->getHdr() === 1) ? 'Oui' : 'Non');
                    $this->myExcelWriter->writeCellName('E' . $row, $equipe->getEquipe()->getNom());
                    $this->myExcelWriter->writeCellName('F' . $row, $membre->getIdHal());
                    $this->myExcelWriter->writeCellName('G' . $row, $membre->getDateDepart()?->format('d/m/Y'));
                    $this->myExcelWriter->writeCellName('H' . $row, ($membre->getAncienMembresCrestic() === true || $membre->getAncienMembresCrestic() === 1) ? 'Oui' : 'Non');
                    $this->myExcelWriter->writeCellName('I' . $row, $membre->getEmail());
                    ++$row;
                }
            } else {
                $this->myExcelWriter->writeCellName('A' . $row, $membre->getNom());
                $this->myExcelWriter->writeCellName('B' . $row, $membre->getPrenom());
                $this->myExcelWriter->writeCellName('C' . $row, $membre->getStatus());
                $this->myExcelWriter->writeCellName('D' . $row, ($membre->getHdr() === true || $membre->getHdr() === 1) ? 'Oui' : 'Non');
                $this->myExcelWriter->writeCellName('E' . $row, '-');
                $this->myExcelWriter->writeCellName('F' . $row, $membre->getIdHal());
                $this->myExcelWriter->writeCellName('G' . $row, $membre->getDateDepart()?->format('d/m/Y'));
                $this->myExcelWriter->writeCellName('H' . $row, ($membre->getAncienMembresCrestic() === true || $membre->getAncienMembresCrestic() === 1) ? 'Oui' : 'Non');
                $this->myExcelWriter->writeCellName('I' . $row, $membre->getEmail());
                ++$row;
            }

        }
        $xlsx = new Xlsx($this->myExcelWriter->getSpreadsheet());
        $name = 'membres_crestic_' . date('Y-m-d_H-i-s');
        return new StreamedResponse(
            static function () use ($xlsx): void {
                $xlsx->save('php://output');
            },
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment;filename="' . $name . '.xlsx"',
            ]
        );
    }
}
