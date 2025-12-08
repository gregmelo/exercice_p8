<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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

    /**
     * Ajout d'une nouvelle voiture
     *
     * @param Request $request
     * @param EntityManagerInterface $entityManager
     * @return Response
     */
    #[Route('/voiture/ajouter', name: 'app_voiture_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $entityManager): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($voiture);
            $entityManager->flush();

            $this->addFlash('success', 'La voiture a été ajoutée avec succès.');

            return $this->redirectToRoute('app_voiture_detail', ['id' => $voiture->getId()]);
        }

        return $this->render('nouvelle-voiture.html.twig', [
            'form' => $form,
        ]);
    }
}
