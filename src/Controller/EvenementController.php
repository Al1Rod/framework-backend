<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Form\ReservationType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EvenementController extends AbstractController
{
    // Evenement detail (ParamConverter, 404 si absent) + formulaire reservation
    #[Route('/evenement/{id}', name: 'app_evenement_show')]
    public function show(Evenement $evenement): Response
    {
        $form = $this->createForm(ReservationType::class, new Reservation());

        return $this->render('evenement/show.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }
}
