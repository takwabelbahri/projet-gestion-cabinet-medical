<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class PatientDashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_patient_dashboard')]
    public function index(): Response
    {
        // Vérifie qu'il y a quelqu’un connecté
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // 🔁 Redirige vers le tableau de bord du médecin
        return $this->redirectToRoute('app_home');
    }
}
