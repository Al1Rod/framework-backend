<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

// Gestion des evenements : reservee aux administrateurs
#[IsGranted('ROLE_ADMIN')]
#[Route('/admin/evenement')]
final class EvenementController extends AbstractController
{
    // Liste de tous les evenements, du plus recent au plus ancien
    #[Route('', name: 'app_admin_evenement_index', methods: ['GET'])]
    public function index(EvenementRepository $evenementRepository): Response
    {
        return $this->render('admin/evenement/index.html.twig', [
            'evenements' => $evenementRepository->findBy([], ['dateEvenement' => 'DESC']),
        ]);
    }

    // Ajout d'un evenement
    #[Route('/nouveau', name: 'app_admin_evenement_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->uploadAffiche($form, $evenement);
            $em->persist($evenement);
            $em->flush();

            $this->addFlash('success', 'flash.evenement_ajoute');
            return $this->redirectToRoute('app_admin_evenement_index');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('error', 'flash.evenement_erreur');
        }

        return $this->render('admin/evenement/new.html.twig', [
            'form' => $form,
        ]);
    }

    // Modification d'un evenement
    #[Route('/{id}/modifier', name: 'app_admin_evenement_edit', methods: ['GET', 'POST'])]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Nouvelle affiche envoyee : l'ancien fichier est supprime
            $ancienneAffiche = $evenement->getAffiche();
            if ($this->uploadAffiche($form, $evenement) && $ancienneAffiche) {
                $ancienChemin = $this->getParameter('affiches_directory') . '/' . $ancienneAffiche;
                if (file_exists($ancienChemin)) {
                    unlink($ancienChemin);
                }
            }
            $em->flush();

            $this->addFlash('success', 'flash.evenement_modifie');
            return $this->redirectToRoute('app_admin_evenement_index');
        }

        if ($form->isSubmitted()) {
            $this->addFlash('error', 'flash.evenement_erreur');
        }

        return $this->render('admin/evenement/edit.html.twig', [
            'evenement' => $evenement,
            'form' => $form,
        ]);
    }

    // Suppression en POST avec CSRF (les reservations partent avec, onDelete CASCADE)
    #[Route('/{id}/supprimer', name: 'app_admin_evenement_delete', methods: ['POST'])]
    public function delete(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('delete' . $evenement->getId(), $request->request->get('_token'))) {
            $this->addFlash('error', 'flash.evenement_csrf');
            return $this->redirectToRoute('app_admin_evenement_index');
        }

        $em->remove($evenement);
        $em->flush();

        $this->addFlash('success', 'flash.evenement_supprime');
        return $this->redirectToRoute('app_admin_evenement_index');
    }

    // Enregistre l'affiche envoyee sous un nom unique ; renvoie true si un fichier a ete enregistre
    private function uploadAffiche(FormInterface $form, Evenement $evenement): bool
    {
        /** @var UploadedFile|null $file */
        $file = $form->get('affiche')->getData();
        if (!$file) {
            return false;
        }

        $nom = uniqid() . '.' . $file->guessExtension();
        try {
            $file->move($this->getParameter('affiches_directory'), $nom);
        } catch (FileException) {
            $this->addFlash('error', 'flash.evenement_upload_erreur');
            return false;
        }

        $evenement->setAffiche($nom);
        return true;
    }
}
