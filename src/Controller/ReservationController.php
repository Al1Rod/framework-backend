<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Form\ReservationType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Acces utilisateurs connectes
#[IsGranted('ROLE_USER')]
final class ReservationController extends AbstractController
{
    // Reservation ajout + controle places
    #[Route('/reservation/evenement/{id}', name: 'app_reservation_new', methods: ['POST'])]
    public function new(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        $reservation = new Reservation();
        $form = $this->createForm(ReservationType::class, $reservation);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            // Refus evenement passe
            if ($evenement->isPasse()) {
                $this->addFlash('error', 'flash.reservation_passe');
                return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
            }

            // Refus places insuffisantes
            if ($reservation->getNbPlaces() > $evenement->getPlacesRestantes()) {
                $this->addFlash('error', 'flash.reservation_places');
                return $this->redirectToRoute('app_evenement_show', ['id' => $evenement->getId()]);
            }

            // Utilisateur + evenement remplis dans le code
            $reservation->setUtilisateur($this->getUser());
            $reservation->setEvenement($evenement);
            $em->persist($reservation);
            $em->flush();

            $this->addFlash('success', 'flash.reservation_ok');
            return $this->redirectToRoute('app_reservation_index');
        }

        // Formulaire invalide : fiche affichee avec les erreurs
        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    // Mes reservations liste
    #[Route('/mes-reservations', name: 'app_reservation_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $reservations = $em->getRepository(Reservation::class)->findBy(
            ['utilisateur' => $this->getUser()],
            ['dateReservation' => 'DESC']
        );

        return $this->render('reservation/index.html.twig', [
            'reservations' => $reservations,
        ]);
    }

    // Reservation annulation : CSRF + proprietaire
    #[Route('/mes-reservations/{id}/annuler', name: 'app_reservation_annuler', methods: ['POST'])]
    public function annuler(Reservation $reservation, Request $request, EntityManagerInterface $em): Response
    {
        // Proprietaire sinon 403
        if ($reservation->getUtilisateur() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        // Verification CSRF
        if (!$this->isCsrfTokenValid('annuler' . $reservation->getId(), $request->request->get('csrf'))) {
            $this->addFlash('error', 'flash.reservation_csrf');
            return $this->redirectToRoute('app_reservation_index');
        }

        // Refus deja annulee ou evenement passe
        if (!$reservation->isEtat() || $reservation->getEvenement()->isPasse()) {
            $this->addFlash('error', 'flash.reservation_annulation_impossible');
            return $this->redirectToRoute('app_reservation_index');
        }

        $reservation->setEtat(false);
        $em->persist($reservation);
        $em->flush();

        $this->addFlash('success', 'flash.reservation_annulee');
        return $this->redirectToRoute('app_reservation_index');
    }
}
