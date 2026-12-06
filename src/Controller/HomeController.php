<?php

namespace App\Controller;

use App\Entity\Categorie;
use App\Entity\Evenement;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    // Accueil : evenements a venir + filtre categorie
    #[Route('/', name: 'app_home')]
    public function index(EntityManagerInterface $em, Request $request): Response
    {
        // Categorie choisie (?categorie=id)
        $categorie = null;
        $idCategorie = $request->query->getInt('categorie');
        if ($idCategorie) {
            $categorie = $em->getRepository(Categorie::class)->findOneBy(['id' => $idCategorie]);
        }

        // Recuperation evenements + categories
        $evenements = $em->getRepository(Evenement::class)->findAVenir($categorie);
        $categories = $em->getRepository(Categorie::class)->findAll();

        return $this->render('home/index.html.twig', [
            'evenements' => $evenements,
            'categories' => $categories,
            'categorie' => $categorie,
        ]);
    }
}
