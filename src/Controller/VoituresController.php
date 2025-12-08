<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VoituresController extends AbstractController
{
    /**
     * page d'accueil
     *
     * @param VoitureRepository $voitureRepository
     * @return Response
     */
    #[Route('/', name: 'app_accueil')]
    public function accueil(VoitureRepository $voitureRepository): Response
    {
        $voitures = $voitureRepository->findAll();

        return $this->render('accueil.html.twig', [
            'voitures' => $voitures,
        ]);
    }

    /**
     * page de détail d'une voiture
     *
     * @param int $id
     * @param VoitureRepository $voitureRepository
     * @return Response
     */
    #[Route('/voiture/{id}', name: 'app_voiture_detail', requirements: ['id' => '\d+'])]
    public function detail(int $id, VoitureRepository $voitureRepository): Response
    {
        $voiture = $voitureRepository->find($id);

        if (!$voiture) {
            $this->addFlash('error', 'Cette voiture n\'existe pas.');
            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('voiture.html.twig', [
            'voiture' => $voiture,
        ]);
    }

    /**
     * Suppression d'une voiture
     *
     * @param int $id
     * @param VoitureRepository $voitureRepository
     * @param EntityManagerInterface $entityManager
     * @return Response
     */
    #[Route('/voiture/{id}/supprimer', name: 'app_voiture_supprimer', requirements: ['id' => '\d+'])]
    public function supprimer(int $id, VoitureRepository $voitureRepository, EntityManagerInterface $entityManager): Response
    {
        $voiture = $voitureRepository->find($id);

        if (!$voiture) {
            $this->addFlash('error', 'Cette voiture n\'existe pas.');
            return $this->redirectToRoute('app_accueil');
        }

        $entityManager->remove($voiture);
        $entityManager->flush();

        $this->addFlash('success', 'La voiture a été supprimée avec succès.');

        return $this->redirectToRoute('app_accueil');
    }
}
