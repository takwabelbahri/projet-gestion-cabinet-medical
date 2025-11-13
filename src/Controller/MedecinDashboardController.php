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
        // Vérifie que l'utilisateur est connecté
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Récupère les données nécessaires
        $patients = $patientRepository->findAll();
        $rendezVous = $rendezVousRepository->findAll();
        $consultations = $consultationRepository->findAll();

        // Statistiques
        $totalPatients = count($patients);
        $totalRendezVous = count($rendezVous);
        $totalConsultations = count($consultations);

        // On rend le bon template (dossier renommé "medecin_dashboard")
        return $this->render('medecin_dashboard/index.html.twig', [
            'user' => $user,
            'totalPatients' => $totalPatients,
            'totalRendezVous' => $totalRendezVous,
            'totalConsultations' => $totalConsultations,
            'rendezVous' => $rendezVous,
            'consultations' => $consultations,
        ]);
    }
}
