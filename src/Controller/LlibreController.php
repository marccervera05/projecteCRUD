<?php

namespace App\Controller;

use App\Entity\Llibre;
use App\Form\LlibreType;
use App\Repository\LlibreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * CRUD de llibres, generat amb make:crud i adaptat.
 */
#[Route('/llibre')]
final class LlibreController extends AbstractController
{
    // Llistat de tots els llibres ordenats per títol
    #[Route(name: 'app_llibre_index', methods: ['GET'])]
    public function index(LlibreRepository $llibreRepository): Response
    {
        return $this->render('llibre/index.html.twig', [
            'llibres' => $llibreRepository->findBy([], ['titol' => 'ASC']),
        ]);
    }

    // Mostra el formulari de creació i, si és vàlid, desa el llibre nou
    #[Route('/new', name: 'app_llibre_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $llibre = new Llibre();
        $form = $this->createForm(LlibreType::class, $llibre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($llibre);
            $entityManager->flush();
            $this->addFlash('success', 'Llibre creat correctament.');

            return $this->redirectToRoute('app_llibre_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('llibre/new.html.twig', [
            'llibre' => $llibre,
            'form' => $form,
        ]);
    }

    // Fitxa d'un llibre. Symfony el busca per l'id i retorna 404 si no existeix
    #[Route('/{id}', name: 'app_llibre_show', methods: ['GET'])]
    public function show(Llibre $llibre): Response
    {
        return $this->render('llibre/show.html.twig', [
            'llibre' => $llibre,
        ]);
    }

    // Mostra el formulari d'edició i, si és vàlid, desa els canvis
    #[Route('/{id}/edit', name: 'app_llibre_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Llibre $llibre, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LlibreType::class, $llibre);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Llibre actualitzat.');

            return $this->redirectToRoute('app_llibre_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('llibre/edit.html.twig', [
            'llibre' => $llibre,
            'form' => $form,
        ]);
    }

    // Esborra el llibre només si el token CSRF és correcte
    #[Route('/{id}', name: 'app_llibre_delete', methods: ['POST'])]
    public function delete(Request $request, Llibre $llibre, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$llibre->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($llibre);
            $entityManager->flush();
            $this->addFlash('success', 'Llibre esborrat.');
        }

        return $this->redirectToRoute('app_llibre_index', [], Response::HTTP_SEE_OTHER);
    }
}
