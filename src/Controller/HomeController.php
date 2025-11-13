<?php

namespace App\Controller;

use App\Repository\PatientRepository;
use App\Repository\RendezVousRepository;
use App\Repository\ConsultationRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        PatientRepository $patientRepository,
        RendezVousRepository $rendezVousRepository,
        ConsultationRepository $consultationRepository
    ): Response {

        return $this->render('home/index.html.twig', [
            'patients' => $patientRepository->findAll(),
            'rendezVous' => $rendezVousRepository->findAll(),
            'consultations' => $consultationRepository->findAll(),
        ]);
    }
}
