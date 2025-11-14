<?php

namespace App\Controller;

use App\Repository\PatientRepository;
use App\Repository\RendezVousRepository;
use App\Repository\ConsultationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class MedecinDashboardController extends AbstractController
{
    #[Route('/medecin/dashboard', name: 'app_medecin_dashboard')]
    public function index(
        PatientRepository $patientRepository,
        RendezVousRepository $rendezVousRepository,
        ConsultationRepository $consultationRepository
    ): Response {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Données générales
        $patients = $patientRepository->findAll();
        $rendezVous = $rendezVousRepository->findAll();
        $consultations = $consultationRepository->findAll();

        $totalPatients = count($patients);
        $totalRendezVous = count($rendezVous);
        $totalConsultations = count($consultations);

        // ========================
        // Statistiques RDV par mois (année en cours)
        // ========================
        $currentYear = (int) date('Y');
        $rdvStats = [
            'labels' => [], // Mois
            'data' => []    // Nombre de RDV
        ];

        for ($month = 1; $month <= 12; $month++) {
            $rdvStats['labels'][] = date('F', mktime(0, 0, 0, $month, 1)); // Nom du mois
            $startOfMonth = new \DateTime("$currentYear-$month-01 00:00:00");
            $endOfMonth = (clone $startOfMonth)->modify('last day of this month')->setTime(23, 59, 59);

            $count = $rendezVousRepository->createQueryBuilder('r')
                ->select('count(r.id)')
                ->where('r.date BETWEEN :start AND :end')
                ->setParameter('start', $startOfMonth)
                ->setParameter('end', $endOfMonth)
                ->getQuery()
                ->getSingleScalarResult();

            $rdvStats['data'][] = (int) $count;
        }

        return $this->render('medecin_dashboard/index.html.twig', [
            'user' => $user,
            'totalPatients' => $totalPatients,
            'totalRendezVous' => $totalRendezVous,
            'totalConsultations' => $totalConsultations,
            'rendezVous' => $rendezVous,
            'consultations' => $consultations,
            'rdvStats' => $rdvStats
        ]);
    }
}
