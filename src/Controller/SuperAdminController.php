<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Repository\EvenementRepository;
use App\Repository\ReservationRepository;
use App\Repository\UtilisateurRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Pages de consultation reservees au super administrateur
#[IsGranted('ROLE_SUPER_ADMIN')]
#[Route('/super-admin')]
final class SuperAdminController extends AbstractController
{
    // Evenements complets (requete personnalisee findComplets)
    #[Route('/evenements-complets', name: 'app_super_admin_complets', methods: ['GET'])]
    public function complets(EvenementRepository $evenementRepository): Response
    {
        return $this->render('super_admin/complets.html.twig', [
            'evenements' => $evenementRepository->findComplets(),
        ]);
    }

    // Reservations d'un evenement avec le nom des utilisateurs
    #[Route('/evenement/{id}/reservations', name: 'app_super_admin_reservations', methods: ['GET'])]
    public function reservations(Evenement $evenement, ReservationRepository $reservationRepository): Response
    {
        return $this->render('super_admin/reservations.html.twig', [
            'evenement' => $evenement,
            'reservations' => $reservationRepository->findByEvenementAvecUtilisateur($evenement),
        ]);
    }

    // Utilisateurs inscrits aujourd'hui
    #[Route('/inscrits-aujourdhui', name: 'app_super_admin_inscrits', methods: ['GET'])]
    public function inscrits(UtilisateurRepository $utilisateurRepository): Response
    {
        return $this->render('super_admin/inscrits.html.twig', [
            'utilisateurs' => $utilisateurRepository->findInscritsAujourdhui(),
        ]);
    }
}
