<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        // ✅ Si l'utilisateur est déjà connecté, on le redirige vers le tableau de bord du médecin
        if ($this->getUser()) {
            return $this->redirectToRoute('app_medecin_dashboard');
        }

        // Récupération de la dernière erreur de connexion et du dernier identifiant saisi
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        // Affichage du formulaire de connexion
        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Symfony gère cette méthode automatiquement.
        throw new \LogicException('Cette méthode peut rester vide, elle est gérée par Symfony.');
    }
}
