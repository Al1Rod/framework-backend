<?php

namespace App\Controller;

use App\Form\CompteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Acces utilisateurs connectes
#[IsGranted('ROLE_USER')]
final class CompteController extends AbstractController
{
    // Mon compte : modification nom, prenom, email
    #[Route('/mon-compte', name: 'app_compte')]
    public function index(Request $request, EntityManagerInterface $em): Response
    {
        // Formulaire edition utilisateur connecte
        $utilisateur = $this->getUser();
        $form = $this->createForm(CompteType::class, $utilisateur);

        // Soumission + validation
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($utilisateur);
            $em->flush();

            $this->addFlash('success', 'flash.compte_ok');
            return $this->redirectToRoute('app_compte');
        }

        // Formulaire invalide : valeurs base restaurees (evite deconnexion) + message erreur
        if ($form->isSubmitted()) {
            $em->refresh($utilisateur);
            $this->addFlash('error', 'flash.compte_erreur');
        }

        return $this->render('compte/index.html.twig', [
            'form' => $form,
        ]);
    }
}
