<?php

namespace App\Controller;

use App\Entity\BacCulture;
use App\Entity\Bassin;
use App\Entity\ReleveQualite;
use App\Entity\Tache;
use App\Repository\BacCultureRepository;
use App\Repository\BassinRepository;
use App\Repository\ReleveQualiteRepository;
use App\Repository\TacheRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AquaSmartController extends AbstractController
{
    #[Route('/', name: 'app_dashboard')]
    public function index(
        Request $request,
        BassinRepository $bassinRepository,
        BacCultureRepository $bacRepository,
        ReleveQualiteRepository $releveRepository,
        TacheRepository $tacheRepository
    ): Response {
        $recherchePlante = trim((string) $request->query->get('plante', ''));
        $filtreAlerte = $request->query->get('alerte', '');

        $bassins = $bassinRepository->findAll();
        $bacs = $bacRepository->findAll();
        $taches = $tacheRepository->findBy([], ['datePrevue' => 'ASC']);

        $etatsBassins = [];
        $nbAlertes = 0;

        foreach ($bassins as $bassin) {
            $dernierReleve = $releveRepository->findOneBy(['bassin' => $bassin], ['date' => 'DESC']);
            $enAlerte = false;
            $raisonAlerte = 'Paramètres optimaux';

            if ($dernierReleve) {
                $raisons = [];
                if ($dernierReleve->getNitratesMgL() > 50) {
                    $raisons[] = 'Nitrates élevés (' . $dernierReleve->getNitratesMgL() . ' mg/L)';
                }
                if ($dernierReleve->getNitritesMgL() > 0.5) {
                    $raisons[] = 'Nitrites toxiques (' . $dernierReleve->getNitritesMgL() . ' mg/L)';
                }
                if ($dernierReleve->getPh() < 6.5 || $dernierReleve->getPh() > 7.5) {
                    $raisons[] = 'pH hors norme (' . $dernierReleve->getPh() . ')';
                }
                if ($dernierReleve->getTemperature() < 18 || $dernierReleve->getTemperature() > 28) {
                    $raisons[] = 'Température critique (' . $dernierReleve->getTemperature() . ' °C)';
                }

                if (count($raisons) > 0) {
                    $enAlerte = true;
                    $raisonAlerte = implode(' | ', $raisons);
                    $nbAlertes++;
                }
            }

            if ($filtreAlerte === '1' && !$enAlerte) {
                continue;
            }

            if ($recherchePlante !== '') {
                $trouve = false;
                foreach ($bacs as $bac) {
                    if ($bac->getBassin() === $bassin && stripos($bac->getVarietePlante(), $recherchePlante) !== false) {
                        $trouve = true;
                        break;
                    }
                }
                if (!$trouve) {
                    continue;
                }
            }

            $etatsBassins[] = [
                'bassin' => $bassin,
                'dernierReleve' => $dernierReleve,
                'enAlerte' => $enAlerte,
                'raisonAlerte' => $raisonAlerte,
            ];
        }

        $bacsFiltres = array_filter($bacs, function ($bac) use ($recherchePlante) {
            if ($recherchePlante === '') {
                return true;
            }
            return stripos($bac->getVarietePlante(), $recherchePlante) !== false;
        });

        return $this->render('aqua_smart/index.html.twig', [
            'etatsBassins' => $etatsBassins,
            'totalBassins' => count($bassins),
            'totalBacs' => count($bacs),
            'nbAlertes' => $nbAlertes,
            'tachesEnAttente' => count(array_filter($taches, fn($t) => $t->getStatut() !== 'Terminée')),
            'bacs' => $bacsFiltres,
            'recherchePlante' => $recherchePlante,
            'filtreAlerte' => $filtreAlerte,
        ]);
    }

    // ==================== 1. GESTION DES BASSINS (POISSONS) ====================

    #[Route('/bassins', name: 'app_bassins')]
    public function bassins(BassinRepository $bassinRepository): Response
    {
        return $this->render('aqua_smart/bassins.html.twig', [
            'bassins' => $bassinRepository->findAll(),
        ]);
    }

    #[Route('/bassins/ajout', name: 'app_bassin_ajout', methods: ['POST'])]
    public function ajoutBassin(Request $request, EntityManagerInterface $em): Response
    {
        $bassin = new Bassin();
        $bassin->setNom($request->request->get('nom'));
        $bassin->setEspecePoisson($request->request->get('espece_poisson'));
        $bassin->setNombre((int) $request->request->get('nombre'));
        $bassin->setPoidsMoyen((float) $request->request->get('poids_moyen'));
        $bassin->setVolumeEau((float) $request->request->get('volume_eau'));

        $em->persist($bassin);
        $em->flush();

        $this->addFlash('success', 'Bassin ajouté avec succès !');
        return $this->redirectToRoute('app_bassins');
    }

    #[Route('/bassins/modifier/{id}', name: 'app_bassin_modifier')]
    public function modifierBassin(int $id, BassinRepository $repo, Request $request, EntityManagerInterface $em): Response
    {
        $bassin = $repo->find($id);
        if (!$bassin) {
            return $this->redirectToRoute('app_bassins');
        }

        if ($request->isMethod('POST')) {
            $bassin->setNom($request->request->get('nom'));
            $bassin->setEspecePoisson($request->request->get('espece_poisson'));
            $bassin->setNombre((int) $request->request->get('nombre'));
            $bassin->setPoidsMoyen((float) $request->request->get('poids_moyen'));
            $bassin->setVolumeEau((float) $request->request->get('volume_eau'));

            $em->flush();
            $this->addFlash('success', 'Bassin mis à jour !');
            return $this->redirectToRoute('app_bassins');
        }

        return $this->render('aqua_smart/bassin_modifier.html.twig', [
            'bassin' => $bassin,
        ]);
    }

    #[Route('/bassins/supprimer/{id}', name: 'app_bassin_supprimer')]
    public function supprimerBassin(int $id, BassinRepository $repo, EntityManagerInterface $em): Response
    {
        $bassin = $repo->find($id);
        if ($bassin) {
            $em->remove($bassin);
            $em->flush();
            $this->addFlash('warning', 'Bassin supprimé.');
        }
        return $this->redirectToRoute('app_bassins');
    }

    // ==================== 2. GESTION DES BACS DE CULTURE (PLANTES) ====================

    #[Route('/bacs', name: 'app_bacs')]
    public function bacs(BacCultureRepository $bacRepository, BassinRepository $bassinRepository): Response
    {
        return $this->render('aqua_smart/bacs.html.twig', [
            'bacs' => $bacRepository->findAll(),
            'bassins' => $bassinRepository->findAll(),
        ]);
    }

    #[Route('/bacs/ajout', name: 'app_bac_ajout', methods: ['POST'])]
    public function ajoutBac(Request $request, BassinRepository $bassinRepo, EntityManagerInterface $em): Response
    {
        $bassin = $bassinRepo->find($request->request->get('bassin_id'));
        if ($bassin) {
            $bac = new BacCulture();
            $bac->setIdentifiant($request->request->get('identifiant'));
            $bac->setVarietePlante($request->request->get('variete_plante'));
            $bac->setStadeCroissance($request->request->get('stade_croissance'));
            $bac->setDateSemis(new \DateTime($request->request->get('date_semis')));
            $bac->setBassin($bassin);

            $em->persist($bac);
            $em->flush();
            $this->addFlash('success', 'Bac de culture ajouté !');
        }
        return $this->redirectToRoute('app_bacs');
    }

    #[Route('/bacs/modifier/{id}', name: 'app_bac_modifier')]
    public function modifierBac(int $id, BacCultureRepository $bacRepo, BassinRepository $bassinRepo, Request $request, EntityManagerInterface $em): Response
    {
        $bac = $bacRepo->find($id);
        if (!$bac) {
            return $this->redirectToRoute('app_bacs');
        }

        if ($request->isMethod('POST')) {
            $bassin = $bassinRepo->find($request->request->get('bassin_id'));
            $bac->setIdentifiant($request->request->get('identifiant'));
            $bac->setVarietePlante($request->request->get('variete_plante'));
            $bac->setStadeCroissance($request->request->get('stade_croissance'));
            $bac->setDateSemis(new \DateTime($request->request->get('date_semis')));
            if ($bassin) {
                $bac->setBassin($bassin);
            }

            $em->flush();
            $this->addFlash('success', 'Bac de culture modifié !');
            return $this->redirectToRoute('app_bacs');
        }

        return $this->render('aqua_smart/bac_modifier.html.twig', [
            'bac' => $bac,
            'bassins' => $bassinRepo->findAll(),
        ]);
    }

    #[Route('/bacs/supprimer/{id}', name: 'app_bac_supprimer')]
    public function supprimerBac(int $id, BacCultureRepository $bacRepo, EntityManagerInterface $em): Response
    {
        $bac = $bacRepo->find($id);
        if ($bac) {
            $em->remove($bac);
            $em->flush();
            $this->addFlash('warning', 'Bac de culture supprimé.');
        }
        return $this->redirectToRoute('app_bacs');
    }

    // ==================== 3. SURVEILLANCE DES PARAMÈTRES (RELEVÉS QUALITÉ) ====================

    #[Route('/releves', name: 'app_releves')]
    public function releves(ReleveQualiteRepository $releveRepository, BassinRepository $bassinRepository): Response
    {
        return $this->render('aqua_smart/releves.html.twig', [
            'releves' => $releveRepository->findBy([], ['date' => 'DESC']),
            'bassins' => $bassinRepository->findAll(),
        ]);
    }

    #[Route('/releves/ajout', name: 'app_releve_ajout', methods: ['POST'])]
    public function ajoutReleve(Request $request, BassinRepository $bassinRepo, EntityManagerInterface $em): Response
    {
        $bassin = $bassinRepo->find($request->request->get('bassin_id'));
        if ($bassin) {
            $releve = new ReleveQualite();
            $releve->setBassin($bassin);
            $releve->setPh((float) $request->request->get('ph'));
            $releve->setNitratesMgL((float) $request->request->get('nitrates_mg_l'));
            $releve->setNitritesMgL((float) $request->request->get('nitrites_mg_l'));
            $releve->setTemperature((float) $request->request->get('temperature'));
            $releve->setDate(new \DateTime());

            $em->persist($releve);
            $em->flush();
            $this->addFlash('success', 'Relevé de qualité enregistré !');
        }
        return $this->redirectToRoute('app_releves');
    }

    #[Route('/releves/supprimer/{id}', name: 'app_releve_supprimer')]
    public function supprimerReleve(int $id, ReleveQualiteRepository $repo, EntityManagerInterface $em): Response
    {
        $releve = $repo->find($id);
        if ($releve) {
            $em->remove($releve);
            $em->flush();
            $this->addFlash('warning', 'Relevé supprimé.');
        }
        return $this->redirectToRoute('app_releves');
    }

    // ==================== 4. JOURNAL DES TÂCHES ====================

    #[Route('/taches', name: 'app_taches')]
    public function taches(TacheRepository $tacheRepository, BassinRepository $bassinRepository): Response
    {
        return $this->render('aqua_smart/taches.html.twig', [
            'taches' => $tacheRepository->findBy([], ['datePrevue' => 'ASC']),
            'bassins' => $bassinRepository->findAll(),
        ]);
    }

    #[Route('/taches/ajout', name: 'app_tache_ajout', methods: ['POST'])]
    public function ajoutTache(Request $request, BassinRepository $bassinRepo, EntityManagerInterface $em): Response
    {
        $bassin = $bassinRepo->find($request->request->get('bassin_id'));
        if ($bassin) {
            $tache = new Tache();
            $tache->setTitre($request->request->get('titre'));
            $tache->setDescription($request->request->get('description'));
            $tache->setDatePrevue(new \DateTime($request->request->get('date_prevue')));
            $tache->setStatut('À faire');
            $tache->setBassin($bassin);

            $em->persist($tache);
            $em->flush();
            $this->addFlash('success', 'Tâche planifiée !');
        }
        return $this->redirectToRoute('app_taches');
    }

    #[Route('/taches/terminer/{id}', name: 'app_tache_terminer')]
    public function terminerTache(int $id, TacheRepository $repo, EntityManagerInterface $em): Response
    {
        $tache = $repo->find($id);
        if ($tache) {
            $tache->setStatut('Terminée');
            $em->flush();
            $this->addFlash('success', 'Tâche marquée comme terminée !');
        }
        return $this->redirectToRoute('app_taches');
    }

    #[Route('/taches/supprimer/{id}', name: 'app_tache_supprimer')]
    public function supprimerTache(int $id, TacheRepository $repo, EntityManagerInterface $em): Response
    {
        $tache = $repo->find($id);
        if ($tache) {
            $em->remove($tache);
            $em->flush();
            $this->addFlash('warning', 'Tâche supprimée.');
        }
        return $this->redirectToRoute('app_taches');
    }
}
