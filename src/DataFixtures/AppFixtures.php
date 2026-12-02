<?php

namespace App\DataFixtures;

use App\Entity\Categorie;
use App\Entity\Evenement;
use App\Entity\Reservation;
use App\Entity\Utilisateur;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

// Données de démonstration : php bin/console doctrine:fixtures:load
class AppFixtures extends Fixture
{
    public function __construct(private readonly UserPasswordHasherInterface $hasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Comptes de test (mot de passe : password)
        $comptes = [
            ['user@test.fr', 'Martin', 'Léa', []],
            ['admin@test.fr', 'Durand', 'Hugo', ['ROLE_ADMIN']],
            ['superadmin@test.fr', 'Bernard', 'Chloé', ['ROLE_SUPER_ADMIN']],
        ];
        $utilisateurs = [];
        foreach ($comptes as [$email, $nom, $prenom, $roles]) {
            $u = (new Utilisateur())->setEmail($email)->setNom($nom)->setPrenom($prenom)->setRoles($roles);
            $u->setPassword($this->hasher->hashPassword($u, 'password'));
            $manager->persist($u);
            $utilisateurs[] = $u;
        }

        $categories = [];
        foreach (['Football', 'Basketball', 'Tennis', 'Rugby', 'Athlétisme'] as $nom) {
            $categories[$nom] = (new Categorie())->setNom($nom);
            $manager->persist($categories[$nom]);
        }

        // [titre, catégorie, date relative, lieu, places, prix]
        $evenements = [
            ['PSG - OM', 'Football', '+10 days 21:00', 'Parc des Princes, Paris', 500, '65.00'],
            ['Finale Coupe de France', 'Football', '+40 days 21:10', 'Stade de France, Saint-Denis', 1000, '45.00'],
            ['Match de gala basket', 'Basketball', '+5 days 20:30', 'Accor Arena, Paris', 300, '35.50'],
            ['Initiation au basket 3x3', 'Basketball', '+3 days 14:00', 'Gymnase Jean Jaurès, Lyon', 4, '0.00'],
            ['Open de tennis : demi-finales', 'Tennis', '+20 days 13:00', 'Court central, Roland-Garros', 200, '80.00'],
            ['Tournoi de tennis amateur', 'Tennis', '+15 days 09:00', 'Tennis Club, Nantes', 32, '15.00'],
            ['Stade Toulousain - RC Toulon', 'Rugby', '+12 days 21:05', 'Stade Ernest-Wallon, Toulouse', 400, '40.00'],
            ['Meeting d\'athlétisme', 'Athlétisme', '+25 days 18:00', 'Stade Charléty, Paris', 250, '25.00'],
            ['Marathon de Paris (passé)', 'Athlétisme', '-30 days 08:00', 'Avenue des Champs-Élysées, Paris', 1000, '90.00'],
            ['Match amical de rugby (passé)', 'Rugby', '-5 days 15:00', 'Stade municipal, Bordeaux', 150, '10.00'],
        ];
        $objets = [];
        foreach ($evenements as [$titre, $cat, $date, $lieu, $places, $prix]) {
            $e = (new Evenement())
                ->setTitre($titre)
                ->setDescription('Description de l\'événement « '.$titre.' ».')
                ->setDateEvenement(new \DateTimeImmutable($date))
                ->setLieu($lieu)
                ->setNbPlaces($places)
                ->setPrix($prix)
                ->setCategorie($categories[$cat]);
            $manager->persist($e);
            $objets[$titre] = $e;
        }

        // [utilisateur, événement, places, active ?]
        $reservations = [
            [0, 'PSG - OM', 2, true],
            [0, 'Match de gala basket', 1, false],
            [0, 'Marathon de Paris (passé)', 1, true],
            [1, 'PSG - OM', 4, true],
            // Événement complet : 4 places sur 4 réservées
            [0, 'Initiation au basket 3x3', 3, true],
            [1, 'Initiation au basket 3x3', 1, true],
        ];
        foreach ($reservations as [$u, $titre, $places, $etat]) {
            $r = (new Reservation())
                ->setUtilisateur($utilisateurs[$u])
                ->setEvenement($objets[$titre])
                ->setNbPlaces($places)
                ->setEtat($etat);
            $manager->persist($r);
        }

        $manager->flush();
    }
}
